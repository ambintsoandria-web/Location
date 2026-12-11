<?php

if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../vendor/autoload.php';
$ds = DIRECTORY_SEPARATOR;
$app = Flight::app();
$config = require __DIR__ . '/../app/config/config.php';
$path = $config['database']['file_path'];
if (!is_file($path)) {
    throw new RuntimeException('Base introuvable.');
}
$db = new PDO('sqlite:' . $path);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$changes = ['users' => ['pending_email' => 'TEXT', 'email_verified_at' => 'TEXT'], 'auth_tokens' => ['email_cible' => 'TEXT']];
$backup = $path . '.before-email-' . date('YmdHis') . '.bak';
if (!copy($path, $backup)) {
    throw new RuntimeException('Sauvegarde impossible.');
}
$db->beginTransaction();
try {
    foreach ($changes as $table => $columns) {
        $existing = $db->query('PRAGMA table_info(' . $table . ')')->fetchAll(PDO::FETCH_COLUMN, 1);
        foreach ($columns as $name => $type) {
            if (!in_array($name, $existing, true)) {
                $db->exec('ALTER TABLE ' . $table . ' ADD COLUMN ' . $name . ' ' . $type);
            }
        }
    }
    $db->commit();
} catch (Throwable $error) {
    $db->rollBack();
    throw $error;
}
echo "Migration email terminée, données conservées.\n";
