<?php
header('Content-Type: application/json');

$maxSize = 20 * 1024 * 1024; // 20 MB
$allowed = [
    'audio/webm', 'audio/ogg', 'audio/wav', 'audio/x-wav', 'audio/mpeg'
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

if (!isset($_FILES['file'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'No file uploaded']);
    exit;
}

$f = $_FILES['file'];
if ($f['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Upload error code: ' . $f['error']]);
    exit;
}

if ($f['size'] > $maxSize) {
    http_response_code(413);
    echo json_encode(['ok' => false, 'error' => 'File too large']);
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $f['tmp_name']);
finfo_close($finfo);

if (!in_array($mime, $allowed)) {
    http_response_code(415);
    echo json_encode(['ok' => false, 'error' => 'Unsupported media type: ' . $mime]);
    exit;
}

$uploads = __DIR__ . '/uploads';
if (!is_dir($uploads)) mkdir($uploads, 0755, true);

$basename = bin2hex(random_bytes(8));
$ext = pathinfo($f['name'], PATHINFO_EXTENSION) ?: 'webm';
$target = $uploads . '/' . $basename . '.' . $ext;

if (!move_uploaded_file($f['tmp_name'], $target)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Failed to save uploaded file']);
    exit;
}

// Respond with the saved path (relative) and a job id placeholder.
echo json_encode(['ok' => true, 'file' => 'uploads/' . basename($target), 'job_id' => $basename]);
