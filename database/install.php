<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__).'/app/helpers/database.php';
try {
    $schema=file_get_contents(__DIR__.'/schema.sql');
    if($schema===false) throw new RuntimeException('Could not read database/schema.sql.');
    // Apply the table definitions before importing legacy content or seeding defaults.
    $definitions=preg_split('/^\h*INSERT\b/im',$schema,2)[0];
    $definitions=preg_replace('/^\h*--[^\r\n]*/m','',$definitions);
    foreach (explode(';',$definitions) as $sql) {
        $statement=trim($sql);
        if($statement!=='') db()->exec($statement);
    }
    // Upgrade existing password-only installations without replacing their account.
    if (!db()->query("SHOW COLUMNS FROM site_admins LIKE 'email'")->fetch()) {
        db()->exec("ALTER TABLE site_admins ADD COLUMN email VARCHAR(254) NOT NULL DEFAULT '' AFTER id");
    }
    // Import existing JSON only when MySQL has no saved content. Re-running is safe.
    $legacy = dirname(__DIR__).'/app/data/content.json';
    if (db_document('content') === null && is_file($legacy)) {
        $content = json_decode((string)file_get_contents($legacy), true, 512, JSON_THROW_ON_ERROR);
        db_save_document('content', $content);
        echo "Imported existing website content.\n";
    }
    $legacyAdmin = dirname(__DIR__).'/app/data/admin.json';
    if (!db()->query('SELECT id FROM site_admins WHERE id = 1')->fetchColumn() && is_file($legacyAdmin)) {
        $admin = json_decode((string)file_get_contents($legacyAdmin), true, 512, JSON_THROW_ON_ERROR);
        if (!empty($admin['password']) && password_get_info($admin['password'])['algoName'] !== 'unknown') {
            $email=strtolower(trim((string)($admin['email']??'')));
            db()->prepare('INSERT INTO site_admins (id, email, password_hash) VALUES (1, ?, ?)')->execute([filter_var($email,FILTER_VALIDATE_EMAIL)?$email:'',$admin['password']]);
            echo "Imported existing administrator password.\n";
        }
    }
    if (db_document('content') === null) {
        require dirname(__DIR__).'/app/helpers/functions.php';
        require dirname(__DIR__).'/app/data/content.php';
        db_save_document('content', default_content());
        echo "Seeded the website content in MySQL.\n";
    }
    echo "MySQL tables ready. Open /admin.php to manage the website.\n";
} catch (Throwable $error) {
    fwrite(STDERR, "Installation failed: ".$error->getMessage()."\n");
    exit(1);
}
