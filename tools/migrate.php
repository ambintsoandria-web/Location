<?php

if (PHP_SAPI !== 'cli') {
    exit;
}
$ds = DIRECTORY_SEPARATOR;
require __DIR__ . '/../vendor/autoload.php';
$app = Flight::app();
$config = require __DIR__ . '/../app/config/config.php';
$db = new PDO('sqlite:' . $config['database']['file_path']);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$exists = $db->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'type_biens'")->fetchColumn();
if ($exists) {
    exit("Migration déjà appliquée.\n");
}
$backup = $config['database']['file_path'] . '.before-types-' . date('YmdHis') . '.bak';
if (!copy($config['database']['file_path'], $backup)) {
    throw new RuntimeException('Sauvegarde impossible.');
}
try {
    $db->exec(file_get_contents(__DIR__ . '/../database/migrations/001_type_biens.sql'));
} catch (Throwable $error) {
    $db->exec('ROLLBACK');
    throw $error;
}
if ($db->query('PRAGMA foreign_key_check')->fetch()) {
    throw new RuntimeException('Vérifiez les relations de la base.');
}
echo "Migration terminée. Sauvegarde : " . $backup . PHP_EOL;
