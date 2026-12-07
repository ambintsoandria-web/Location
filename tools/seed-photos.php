<?php

use App\Model\Bien;
use App\Model\BienPhoto;

if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/Bien.php';
require __DIR__ . '/../app/models/BienPhoto.php';
$ds = DIRECTORY_SEPARATOR;
$app = Flight::app();
$config = require __DIR__ . '/../app/config/config.php';
$db = new PDO('sqlite:' . $config['database']['file_path']);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');
$photos = json_decode(file_get_contents(__DIR__ . '/../database/demo-photos.json'), true);
if (count($photos) < 12) {
    throw new RuntimeException('Les photos de démonstration sont manquantes.');
}
$covers = [0, 10, 8, 9, 7, 2, 11, 6, 4, 1];
$db->beginTransaction();
try {
    foreach ($covers as $index => $cover) {
        $reference = 'DEMO-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
        $bien = (new Bien($db))->getByReference($reference);
        if (!$bien->id) {
            continue;
        }
        $paths = [$photos[$cover]['file'], $photos[3]['file'], $photos[5]['file']];
        foreach ($paths as $path) {
            if (!is_file(__DIR__ . '/../public/' . $path)) {
                throw new RuntimeException('Une photo locale est introuvable.');
            }
        }
        (new BienPhoto($db))->addDemoPhotos($bien->id, $paths);
    }
    $db->commit();
} catch (Throwable $error) {
    $db->rollBack();
    throw $error;
}
echo "Photos locales associées aux dix biens de démonstration.\n";
