<?php
declare(strict_types=1);
$rawHost = (string)($_SERVER['HTTP_HOST'] ?? '');
$safeHost = preg_match('/^[a-z0-9.-]+(?::\d+)?$/i', $rawHost) ? $rawHost : 'localhost';
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
define('SITE_URL', ($isHttps ? 'https' : 'http') . '://' . $safeHost);
