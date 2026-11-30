<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/config/environment.php';

function database_config(): array {
    static $config;
    if ($config !== null) return $config;
    $local = dirname(__DIR__).'/config/database.local.php';
    $config = is_file($local) ? require $local : [];
    foreach (['host'=>'127.0.0.1','port'=>3306,'name'=>'shreeji','user'=>'shreeji','password'=>'','setup_key'=>''] as $key=>$default) {
        $config[$key] = environment_value('DB_'.strtoupper($key),(string)($config[$key] ?? $default));
    }
    return $config;
}

function db(): PDO {
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    $c = database_config();
    $pdo = new PDO('mysql:host='.$c['host'].';port='.(int)$c['port'].';dbname='.$c['name'].';charset=utf8mb4', $c['user'], $c['password'], [
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES=>false,
    ]);
    return $pdo;
}

function db_document(string $key): ?array {
    $q = db()->prepare('SELECT payload FROM site_documents WHERE document_key = ?');
    $q->execute([$key]);
    $raw = $q->fetchColumn();
    return $raw === false ? null : json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
}

function db_save_document(string $key, array $value): bool {
    $q = db()->prepare('INSERT INTO site_documents (document_key, payload) VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload), updated_at = CURRENT_TIMESTAMP');
    return $q->execute([$key, json_encode($value, JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)]);
}

function database_unavailable(Throwable $error): never {
    error_log('Website database: '.$error->getMessage());
    http_response_code(503);
    header('Retry-After: 300');
    exit('Website temporarily unavailable. Please check the MySQL configuration and run the database installer.');
}
