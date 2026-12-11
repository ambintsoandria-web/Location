<?php

use App\Model\Bien;
use App\Model\User;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/User.php';
require __DIR__ . '/../app/models/UserPreference.php';
require __DIR__ . '/../app/models/Bien.php';

$ds = DIRECTORY_SEPARATOR;
$app = Flight::app();
$config = require __DIR__ . '/../app/config/config.php';
if (!is_file($config['database']['file_path'])) {
    throw new RuntimeException('Base SQLite introuvable.');
}
$db = new PDO('sqlite:' . $config['database']['file_path']);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');
$password = 'aaaaaaaa';

$comptes = [
    ['Andry', 'Rakoto', 'admin@location.test', 'ADMIN'],
    ['Sarah', 'Rabe', 'agent@location.test', 'AGENT'],
    ['Lucas', 'Andriana', 'agent2@location.test', 'AGENT'],
    ['Miora', 'Rasoa', 'agent3@location.test', 'AGENT'],
    ['Emma', 'Rakoto', 'client@location.test', 'CLIENT'],
    ['Hery', 'Ranaivo', 'client2@location.test', 'CLIENT'],
    ['Lina', 'Rabe', 'client3@location.test', 'CLIENT'],
    ['Tojo', 'Andria', 'client4@location.test', 'CLIENT'],
    ['Aina', 'Rasolo', 'client5@location.test', 'CLIENT'],
    ['Nomena', 'Raja', 'client6@location.test', 'CLIENT'],
];

$annonces = [
    ['Appartement lumineux avec balcon', 'APPARTEMENT', 'Analakely', 75, 3, 650000, '1'],
    ['Villa familiale avec jardin', 'VILLA', 'Ivandry', 220, 6, 2200000, '0'],
    ['Studio meublé proche des commerces', 'STUDIO', 'Ankorondrano', 28, 1, 380000, '1'],
    ['Maison chaleureuse avec terrasse', 'MAISON', 'Ambohijatovo', 110, 4, 950000, '0'],
    ['Bureau moderne et lumineux', 'BUREAU', 'Ankorondrano', 90, 3, 1200000, '0'],
    ['Appartement spacieux en résidence', 'APPARTEMENT', 'Ambatobe', 100, 4, 1100000, '1'],
    ['Petite maison avec cour privée', 'MAISON', 'Itaosy', 85, 3, 550000, '0'],
    ['Studio pratique pour jeune actif', 'STUDIO', 'Ankatso', 24, 1, 280000, '0'],
    ['Villa avec grande terrasse', 'VILLA', 'Talatamaty', 190, 5, 1800000, '1'],
    ['Appartement calme au dernier étage', 'APPARTEMENT', 'Isoraka', 65, 2, 720000, '1'],
];

$db->beginTransaction();
try {
    $users = [];
    foreach ($comptes as $compte) {
        $users[] = (new User($db))->createDemoAccount(
            $compte[0], $compte[1], $compte[2], $compte[3], $password
        );
    }
    foreach ($annonces as $index => $annonce) {
        $agent = $users[1 + $index % 3];
        if ($index === 9) {
            $agent = $users[0];
        }
        $data = [
            'titre' => $annonce[0],
            'description' => 'Ce bien de démonstration offre un cadre agréable dans le quartier de ' . $annonce[2] . '. Pièces lumineuses, agencement pratique et proximité des services. Demandez une visite pour le découvrir.',
            'type_bien' => $annonce[1],
            'quartier' => $annonce[2],
            'adresse' => (12 + $index * 3) . ' rue des Jardins',
            'surface_m2' => $annonce[3],
            'nb_pieces' => $annonce[4],
            'loyer_mensuel' => $annonce[5],
            'caution' => $annonce[5] * 2,
            'meuble' => $annonce[6],
        ];
        $reference = 'DEMO-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
        (new Bien($db))->createDemoBien($agent->id, $reference, $data);
    }
    $db->commit();
} catch (Throwable $error) {
    $db->rollBack();
    throw $error;
}

echo "10 comptes et 10 biens de démonstration disponibles.\n";
echo "Mot de passe commun : " . $password . PHP_EOL;
echo "Relancer cette commande ne crée pas de doublons.\n";
