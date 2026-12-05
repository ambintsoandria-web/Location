<?php

use App\Model\User;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/User.php';

$ds = DIRECTORY_SEPARATOR;
$app = Flight::app();
$config = require __DIR__ . '/../app/config/config.php';
if (!is_file($config['database']['file_path'])) {
    exit("La base SQLite configurée est introuvable.\n");
}
$db = new PDO('sqlite:' . $config['database']['file_path']);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo 'Prénom : ';
$prenom = trim(fgets(STDIN));
echo 'Nom : ';
$nom = trim(fgets(STDIN));
echo 'Email : ';
$email = strtolower(trim(fgets(STDIN)));
echo 'Rôle (AGENT ou ADMIN, AGENT par défaut) : ';
$role = strtoupper(trim(fgets(STDIN)));
if ($role === '') {
    $role = 'AGENT';
}
echo 'Mot de passe (8 à 72 caractères) : ';
$password = rtrim(fgets(STDIN), "\r\n");

if ($prenom === '' || $nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Informations invalides.\n");
}
if (!in_array($role, ['AGENT', 'ADMIN'], true) || strlen($password) < 8 || strlen($password) > 72) {
    exit("Rôle ou mot de passe invalide.\n");
}
$existing = (new User($db))->eq('email', $email)->find();
if ($existing->id) {
    exit("Cette adresse email est déjà utilisée.\n");
}

$user = new User($db);
$user->prenom = $prenom;
$user->nom = $nom;
$user->email = $email;
$user->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
$user->role = $role;
$user->email_verifie = 0;
$user->insert();

echo "Compte créé. Connectez-vous avec cet email sur /login.\n";
