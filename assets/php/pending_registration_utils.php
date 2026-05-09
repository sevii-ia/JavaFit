<?php
/* Author: Vsevolod Zyabkin */

function registrationTempUploadsDir(): string
{
    return __DIR__ . '/../../assets/uploads/tmp/';
}

function pruneStaleRegistrationTempUploads(int $ttlSeconds = 86400): void
{
    $tmpDir = registrationTempUploadsDir();
    if (!is_dir($tmpDir)) {
        return;
    }

    $cutoff = time() - $ttlSeconds;
    foreach (glob($tmpDir . '*') ?: [] as $path) {
        if (!is_file($path)) {
            continue;
        }

        $modifiedAt = @filemtime($path);
        if ($modifiedAt !== false && $modifiedAt < $cutoff) {
            @unlink($path);
        }
    }
}

function deleteRegistrationTempUpload(?string $fileName): void
{
    if (!$fileName) {
        return;
    }

    $path = registrationTempUploadsDir() . basename($fileName);
    if (is_file($path)) {
        @unlink($path);
    }
}

function moveRegistrationTempUploadToFinal(string $tempFileName, string $email): ?string
{
    $tmpAbs = registrationTempUploadsDir() . basename($tempFileName);
    if (!is_file($tmpAbs)) {
        return null;
    }

    $safeEmail = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $email);
    $ext = pathinfo($tempFileName, PATHINFO_EXTENSION);
    $finalRel = "assets/uploads/{$safeEmail}.{$ext}";
    $finalAbs = __DIR__ . '/../../' . $finalRel;

    return rename($tmpAbs, $finalAbs) ? $finalRel : null;
}
