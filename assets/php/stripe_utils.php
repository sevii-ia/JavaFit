<?php
/* Author: Vsevolod Zyabkin */

function stripeClient(): \Stripe\StripeClient
{
    static $client = null;

    if ($client instanceof \Stripe\StripeClient) {
        return $client;
    }

    $client = new \Stripe\StripeClient($_ENV['STRIPE_SECRET_KEY']);
    return $client;
}

function stripeObjectToArray(mixed $value): array
{
    if (is_array($value)) {
        return $value;
    }

    if (is_object($value) && method_exists($value, 'toArray')) {
        $data = $value->toArray();
        return is_array($data) ? $data : [];
    }

    return [];
}

function stripeStringField(mixed $source, string $field): string
{
    $data = stripeObjectToArray($source);
    $value = $data[$field] ?? null;

    return is_scalar($value) ? (string) $value : '';
}

function stripeMetadataField(mixed $source, string $field): string
{
    $data = stripeObjectToArray($source);
    $metadata = stripeObjectToArray($data['metadata'] ?? null);
    $value = $metadata[$field] ?? null;

    return is_scalar($value) ? (string) $value : '';
}

function stripeResolvePlanIdFromPriceId(mysqli $conn, string $priceId): int
{
    if ($priceId === '') {
        return 0;
    }

    $stmt = $conn->prepare("SELECT id_plan FROM planes WHERE stripe_price_id = ? LIMIT 1");
    if (!$stmt) {
        return 0;
    }

    $stmt->bind_param('s', $priceId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return isset($row['id_plan']) ? (int) $row['id_plan'] : 0;
}

function stripeSubscriptionPriceId(mixed $subscription): string
{
    $data = stripeObjectToArray($subscription);
    $items = $data['items']['data'] ?? [];
    if (!is_array($items) || !isset($items[0]) || !is_array($items[0])) {
        return '';
    }

    $price = $items[0]['price'] ?? null;
    if (!is_array($price)) {
        return '';
    }

    return isset($price['id']) && is_scalar($price['id']) ? (string) $price['id'] : '';
}

function stripeResolveCheckoutContext(mysqli $conn, mixed $session): array
{
    $userId = (int) stripeMetadataField($session, 'user_id');
    if ($userId <= 0) {
        $userId = (int) stripeStringField($session, 'client_reference_id');
    }

    $idPlan = (int) stripeMetadataField($session, 'id_plan');
    $stripeSubId = stripeStringField($session, 'subscription');

    if ($idPlan <= 0 && $stripeSubId !== '') {
        try {
            $subscription = stripeClient()->subscriptions->retrieve($stripeSubId, [
                'expand' => ['items.data.price'],
            ]);
            $priceId = stripeSubscriptionPriceId($subscription);
            $idPlan = stripeResolvePlanIdFromPriceId($conn, $priceId);
        } catch (Throwable $e) {
            appLog('stripe', 'Subscription lookup failed during checkout context resolution', [
                'stripe_subscription_id' => $stripeSubId,
                'error' => $e->getMessage(),
            ]);
            $idPlan = 0;
        }
    }

    return [
        'user_id' => $userId,
        'id_plan' => $idPlan,
        'stripe_subscription_id' => $stripeSubId,
    ];
}

function stripeActivateSubscription(mysqli $conn, int $userId, int $idPlan, string $stripeSubId): bool
{
    if ($userId <= 0 || $idPlan <= 0 || $stripeSubId === '') {
        return false;
    }

    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare(
            "SELECT id_suscripcion FROM suscripciones WHERE stripe_subscription_id = ? LIMIT 1 FOR UPDATE"
        );
        if (!$stmt) {
            throw new RuntimeException('No se pudo preparar la consulta de suscripcion.');
        }

        $stmt->bind_param('s', $stripeSubId);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $hoy = date('Y-m-d');
        $fechaFin = date('Y-m-d', strtotime('+30 days'));

        $stmt = $conn->prepare(
            "UPDATE suscripciones
             SET estado = 'cancelado'
             WHERE id_usuario = ? AND estado = 'activo' AND stripe_subscription_id <> ?"
        );
        if (!$stmt) {
            throw new RuntimeException('No se pudo cancelar la suscripcion activa anterior.');
        }

        $stmt->bind_param('is', $userId, $stripeSubId);
        $stmt->execute();
        $stmt->close();

        if ($existing) {
            $stmt = $conn->prepare(
                "UPDATE suscripciones
                 SET id_usuario = ?, id_plan = ?, estado = 'activo', fecha_inicio = ?, fecha_fin = ?
                 WHERE stripe_subscription_id = ?"
            );
            if (!$stmt) {
                throw new RuntimeException('No se pudo actualizar la suscripcion existente.');
            }

            $stmt->bind_param('iisss', $userId, $idPlan, $hoy, $fechaFin, $stripeSubId);
            $stmt->execute();
            $stmt->close();
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO suscripciones
                 (id_usuario, id_plan, estado, fecha_inicio, fecha_fin, stripe_subscription_id)
                 VALUES (?, ?, 'activo', ?, ?, ?)"
            );
            if (!$stmt) {
                throw new RuntimeException('No se pudo crear la suscripcion.');
            }

            $stmt->bind_param('iisss', $userId, $idPlan, $hoy, $fechaFin, $stripeSubId);
            $stmt->execute();
            $stmt->close();
        }

        $conn->commit();
        return true;
    } catch (Throwable $e) {
        $conn->rollback();
        appLog('stripe', 'Subscription activation failed', [
            'user_id' => $userId,
            'id_plan' => $idPlan,
            'stripe_subscription_id' => $stripeSubId,
            'error' => $e->getMessage(),
        ]);

        return false;
    }
}

function stripeLogWebhookIssue(string $message, array $context = []): void
{
    if (isset($context['payload']) && is_string($context['payload'])) {
        $context['payload'] = mb_substr($context['payload'], 0, 1000);
    }

    appLog('stripe', $message, $context);
}
