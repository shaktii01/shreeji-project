<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__).'/app/helpers/database.php';

try {
    $key=(string)database_config()['setup_key'];
    if($key==='') throw new RuntimeException('Set DB_SETUP_KEY in the protected .env file before creating the administrator.');
    if(db()->query('SELECT id FROM site_admins WHERE id=1')->fetchColumn()) {
        throw new RuntimeException('An administrator account already exists.');
    }
    $email=strtolower(trim((string)readline('Administrator email: ')));
    if(!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>254) {
        throw new RuntimeException('Enter a valid email address.');
    }
    $password=(string)readline('Administrator password (8–72 characters): ');
    if(strlen($password)<8 || strlen($password)>72) {
        throw new RuntimeException('Use a password with 8 to 72 characters.');
    }
    db()->prepare('INSERT INTO site_admins (id,email,password_hash) VALUES (1,?,?)')
        ->execute([$email,password_hash($password,PASSWORD_DEFAULT)]);
    echo "Administrator created. Sign in at /login.\n";
} catch(Throwable $error) {
    fwrite(STDERR,'Admin setup failed: '.$error->getMessage()."\n");
    exit(1);
}
