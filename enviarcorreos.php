<?php
require_once 'assets/php/connection.php';
require_once 'assets/php/enviarcorreos.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$stmt = $conn->prepare("SELECT role FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$adminUser = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$adminUser || $adminUser['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Devuelve un array de ['correo' => ..., 'nombre' => ...] para la audiencia dada.
function getAudienceRecipients(mysqli $conn, string $audience): array {
    try {
        switch ($audience) {
            case 'newsletter':
                $res = $conn->query(
                    "SELECT correo, nombre FROM usuarios
                     WHERE quiere_newsletter = 1 AND bloqueado = 0"
                );
                return ($res) ? $res->fetch_all(MYSQLI_ASSOC) : [];

            case 'todos':
                $res = $conn->query(
                    "SELECT correo, nombre FROM usuarios WHERE bloqueado = 0"
                );
                return ($res) ? $res->fetch_all(MYSQLI_ASSOC) : [];

            case 'activos':
                $res = $conn->query(
                    "SELECT DISTINCT u.correo, u.nombre FROM usuarios u
                     INNER JOIN suscripciones s ON s.id_usuario = u.id_usuario
                     WHERE s.estado = 'activo' AND u.bloqueado = 0"
                );
                return ($res) ? $res->fetch_all(MYSQLI_ASSOC) : [];

            case 'basico':
            case 'pro':
            case 'elite':
                $planMap = ['basico' => 'Básico', 'pro' => 'Pro', 'elite' => 'Élite'];
                $nombre  = $planMap[$audience];
                $stmt    = $conn->prepare(
                    "SELECT DISTINCT u.correo, u.nombre FROM usuarios u
                     INNER JOIN suscripciones s ON s.id_usuario = u.id_usuario
                     INNER JOIN planes p ON p.id_plan = s.id_plan
                     WHERE p.nombre = ? AND s.estado = 'activo' AND u.bloqueado = 0"
                );
                if (!$stmt) return [];
                $stmt->bind_param('s', $nombre);
                $stmt->execute();
                $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                return $rows;

            default:
                return [];
        }
    } catch (Throwable $e) {
        error_log('getAudienceRecipients error: ' . $e->getMessage());
        return [];
    }
}

// Obtenemos el conteo para cada audiencia
function audienceCount(mysqli $conn, string $key): int {
    $res = getAudienceRecipients($conn, $key);
    return count($res);
}

$audienceOptions = [
    'newsletter' => 'Suscriptores del newsletter',
    'todos'      => 'Todos los usuarios',
    'activos'    => 'Usuarios con plan activo',
    'basico'     => 'Plan Básico',
    'pro'        => 'Plan Pro',
    'elite'      => 'Plan Élite',
];

// Construimos un array de conteos para cada audiencia.
$audienceCounts = [];
foreach (array_keys($audienceOptions) as $k) {
    $audienceCounts[$k] = audienceCount($conn, $k);
}

// Procesamiento del formulario de envío de correos, incluyendo validación, obtención de destinatarios, envío y preparación de mensaje de resultado.
$sendResult = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $subject   = trim($_POST['subject']   ?? '');
    $bodyText  = trim($_POST['body']      ?? '');
    $audience  = $_POST['audience']       ?? 'newsletter';

    if (!$subject || !$bodyText) {
        $sendResult = ['type' => 'error', 'msg' => 'El asunto y el mensaje son obligatorios.'];
    } elseif (!array_key_exists($audience, $audienceOptions)) {
        $sendResult = ['type' => 'error', 'msg' => 'Audiencia no válida.'];
    } else {
        $recipients = getAudienceRecipients($conn, $audience);

        if (empty($recipients)) {
            $sendResult = ['type' => 'error', 'msg' => 'No hay destinatarios para la audiencia seleccionada.'];
        } else {
            $htmlBody = emailLayout('
                <h1 style="margin:0 0 20px;font-size:1.4rem;font-weight:800;color:#1e293b;">
                    ' . htmlspecialchars($subject) . '
                </h1>
                <div style="color:#334155;font-size:0.95rem;line-height:1.75;white-space:pre-wrap;">'
                    . htmlspecialchars($bodyText)
                . '</div>
            ');

            $sent   = 0;
            $failed = 0;
            foreach ($recipients as $u) {
                $ok = sendMail(
                    $u['correo'],
                    'contacto.javafit@gmail.com',
                    'JavaFit',
                    $subject,
                    $htmlBody
                );
                $ok ? $sent++ : $failed++;
            }

            $msg = "Enviados: {$sent}";
            if ($failed) $msg .= " · Fallidos: {$failed}";
            $sendResult = [
                'type'   => $failed === 0 ? 'success' : 'warn',
                'msg'    => $msg,
                'sent'   => $sent,
                'failed' => $failed,
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Correos - JavaFit</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/enviarcorreos.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="ec-header">
            <h1>Enviar Correos</h1>
            <a href="adminpanel.php" class="ec-back-btn">← Admin Panel</a>
        </div>

        <?php if ($sendResult): ?>
        <div class="ec-msg ec-msg--<?= $sendResult['type'] ?>">
            <?= htmlspecialchars($sendResult['msg']) ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="ec-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

            <div class="ec-field">
                <label for="audience">Destinatarios</label>
                <div class="ec-audience-wrap">
                    <select id="audience" name="audience" class="ec-select">
                        <?php foreach ($audienceOptions as $key => $label): ?>
                        <option value="<?= $key ?>"
                            data-count="<?= $audienceCounts[$key] ?>"
                            <?= (($_POST['audience'] ?? 'newsletter') === $key) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <span id="ec-count-badge" class="ec-count-badge">
                        <?= $audienceCounts[$_POST['audience'] ?? 'newsletter'] ?? 0 ?> destinatario(s)
                    </span>
                </div>
            </div>

            <div class="ec-field">
                <label for="subject">Asunto</label>
                <input type="text" id="subject" name="subject"
                       placeholder="Asunto del correo…"
                       value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"
                       required>
            </div>

            <div class="ec-field">
                <label for="body">Mensaje</label>
                <textarea id="body" name="body" required
                          placeholder="Escribe el contenido del correo…"><?= htmlspecialchars($_POST['body'] ?? '') ?></textarea>
                <p class="ec-hint">El mensaje se enviará con el diseño de marca de JavaFit.</p>
            </div>

            <div class="ec-actions">
                <button type="button" id="ec-preview-btn" class="ec-btn ec-btn--secondary">
                    Vista previa
                </button>
                <button type="submit" class="ec-btn ec-btn--primary">
                    Enviar correos
                </button>
            </div>
        </form>

        <div id="ec-preview-modal" class="ec-modal" hidden>
            <div class="ec-modal-box">
                <div class="ec-modal-header">
                    <span>Vista previa del correo</span>
                    <button type="button" id="ec-preview-close" class="ec-modal-close">✕</button>
                </div>
                <div class="ec-modal-body">
                    <iframe id="ec-preview-frame" title="Vista previa"></iframe>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
    (function () {
        // Badge de destinatarios
        const sel   = document.getElementById('audience');
        const badge = document.getElementById('ec-count-badge');

        function updateBadge() {
            const opt   = sel.options[sel.selectedIndex];
            const count = opt.dataset.count ?? '?';
            badge.textContent = count + ' destinatario' + (count === '1' ? '' : 's');
        }

        sel.addEventListener('change', updateBadge);
        updateBadge();

        // Vista previa
        const previewBtn   = document.getElementById('ec-preview-btn');
        const previewModal = document.getElementById('ec-preview-modal');
        const previewClose = document.getElementById('ec-preview-close');
        const previewFrame = document.getElementById('ec-preview-frame');

        previewBtn.addEventListener('click', () => {
            const subject = document.getElementById('subject').value.trim() || '(sin asunto)';
            const body    = document.getElementById('body').value.trim()   || '(sin contenido)';

            const escaped = body.replace(/&/g,'&amp;').replace(/</g,'&lt;')
                                .replace(/>/g,'&gt;').replace(/\n/g,'<br>');

            const html = `<!DOCTYPE html>
<html><head><meta charset="UTF-8">
<style>
  body{margin:0;padding:24px;background:#f1f5f9;font-family:'Helvetica Neue',Arial,sans-serif;}
  .wrap{max-width:560px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;
        box-shadow:0 4px 24px rgba(0,0,0,.1);}
  .hdr{background:#6366f1;padding:24px 32px;text-align:center;
       font-size:1.6rem;font-weight:900;color:#fff;letter-spacing:-.5px;}
  .hdr span{color:#c7d2fe;}
  .bdy{padding:32px;color:#1e293b;font-size:.95rem;line-height:1.75;}
  .bdy h1{margin:0 0 20px;font-size:1.3rem;color:#1e293b;}
  .ftr{background:#f8fafc;border-top:1px solid #e2e8f0;padding:18px 32px;
       text-align:center;font-size:.78rem;color:#94a3b8;}
</style></head>
<body>
  <div class="wrap">
    <div class="hdr">Java<span>Fit</span></div>
    <div class="bdy">
      <h1>${subject.replace(/</g,'&lt;')}</h1>
      <div>${escaped}</div>
    </div>
    <div class="ftr">© ${new Date().getFullYear()} JavaFit · Tu plataforma de fitness personalizado.</div>
  </div>
</body></html>`;

            previewFrame.srcdoc = html;
            previewModal.hidden  = false;
            document.body.style.overflow = 'hidden';
        });

        function closePreview() {
            previewModal.hidden = true;
            document.body.style.overflow = '';
        }

        previewClose.addEventListener('click', closePreview);
        previewModal.addEventListener('click', (e) => {
            if (e.target === previewModal) closePreview();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closePreview();
        });
    })();
    </script>
</body>
</html>
