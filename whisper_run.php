<?php
// CLI/PHP helper to run the whisper wrapper and print JSON result.
// Usage: php whisper_run.php /path/to/audio [path/to/model]

if (php_sapi_name() !== 'cli') {
    echo json_encode(['ok' => false, 'error' => 'This script is CLI-only']);
    exit(1);
}

$argv = $_SERVER['argv'];
if (count($argv) < 2) {
    fwrite(STDERR, "Usage: php whisper_run.php /path/to/audio [path/to/model]\n");
    exit(2);
}

$audio = $argv[1];
$model = $argv[2] ?? '';

if (!file_exists($audio)) {
    fwrite(STDERR, "Audio file not found: $audio\n");
    echo json_encode(['ok' => false, 'error' => 'audio not found']);
    exit(3);
}

$script = __DIR__ . '/scripts/run_whisper.sh';
if (!file_exists($script)) {
    // fallback to ps1 for Windows
    $ps = __DIR__ . '/scripts/run_whisper.ps1';
    if (file_exists($ps)) {
        $cmd = escapeshellcmd('powershell -NoProfile -ExecutionPolicy Bypass -File ' . $ps) . ' ' . escapeshellarg($audio);
        if ($model) $cmd .= ' ' . escapeshellarg($model);
    } else {
        echo json_encode(['ok' => false, 'error' => 'no wrapper script found']);
        exit(4);
    }
} else {
    $cmd = escapeshellcmd($script) . ' ' . escapeshellarg($audio);
    if ($model) $cmd .= ' ' . escapeshellarg($model);
}

$output = [];
$returnVar = 0;
exec($cmd, $output, $returnVar);

if ($returnVar !== 0) {
    echo json_encode(['ok' => false, 'exit' => $returnVar, 'output' => implode("\n", $output)]);
    exit($returnVar);
}

echo json_encode(['ok' => true, 'output' => implode("\n", $output)]);
