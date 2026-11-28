<?php
declare(strict_types=1);
$file = basename((string)($_GET['file'] ?? ''));
if (!preg_match('/^image-[a-f0-9]+\.(?:jpg|png|webp)$/i', $file)) {
 http_response_code(404);
 exit;
}
$path = dirname(__DIR__, 2) . '/app/uploads/' . $file;
if (!is_file($path)) {
 http_response_code(404);
 exit;
}
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
$mime = ['jpg'=>'image/jpeg', 'png'=>'image/png', 'webp'=>'image/webp'][$ext] ?? 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Length: ' . (string)filesize($path));
header('Cache-Control: public, max-age=31536000, immutable');
header('X-Content-Type-Options: nosniff');
readfile($path);
