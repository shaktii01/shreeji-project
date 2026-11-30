<?php
declare(strict_types=1);
require_once __DIR__.'/environment.php';
date_default_timezone_set(environment_value('APP_TIMEZONE','Asia/Kolkata'));
error_reporting(E_ALL);
ini_set('display_errors',filter_var(environment_value('APP_DEBUG','false'),FILTER_VALIDATE_BOOLEAN)?'1':'0');
ini_set('log_errors','1');
$rawHost = (string)($_SERVER['HTTP_HOST'] ?? '');
$safeHost = preg_match('/^[a-z0-9.-]+(?::\d+)?$/i', $rawHost) ? $rawHost : 'localhost';
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
$configuredUrl=rtrim(environment_value('APP_URL'),'/');
if ($configuredUrl!=='' && (!filter_var($configuredUrl,FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($configuredUrl,PHP_URL_SCHEME)),['http','https'],true) || parse_url($configuredUrl,PHP_URL_USER)!==null || parse_url($configuredUrl,PHP_URL_QUERY)!==null || parse_url($configuredUrl,PHP_URL_FRAGMENT)!==null || !in_array(parse_url($configuredUrl,PHP_URL_PATH),[null,'','/'],true))) {
    throw new RuntimeException('APP_URL must be an HTTP or HTTPS origin, such as http://localhost:8000.');
}
define('SITE_URL', $configuredUrl!=='' ? $configuredUrl : ($isHttps ? 'https' : 'http') . '://' . $safeHost);
define('ADMIN_SESSION_LIFETIME',environment_integer('ADMIN_SESSION_LIFETIME',3600,300,86400));
define('ADMIN_LOGIN_MAX_ATTEMPTS',environment_integer('ADMIN_LOGIN_MAX_ATTEMPTS',8,1,100));
define('ADMIN_LOGIN_WINDOW_SECONDS',environment_integer('ADMIN_LOGIN_WINDOW_SECONDS',900,60,86400));
define('UPLOAD_MAX_BYTES',environment_integer('UPLOAD_MAX_BYTES',6000000,1024,50000000));
define('UPLOAD_MAX_PIXELS',environment_integer('UPLOAD_MAX_PIXELS',40000000,1,100000000));
