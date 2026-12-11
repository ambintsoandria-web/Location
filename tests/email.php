<?php

require __DIR__ . '/../vendor/autoload.php';
date_default_timezone_set('Indian/Antananarivo');
foreach (glob(__DIR__ . '/../app/models/*.php') as $file) {
    require_once $file;
}

$root = dirname(__DIR__);
require_once $root . '/app/utils/helpers.php';
$directory = sys_get_temp_dir() . '/location-test-' . bin2hex(random_bytes(5));
mkdir($directory);
$database = $directory . '/test.db';
$db = new PDO('sqlite:' . $database);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec(file_get_contents($root . '/database/schema.sql'));
$password = 'Test-Location-2026';

function check($condition, $message)
{
    if (!$condition) {
        global $lastResponse;
        $body = preg_replace('/<(style|script)\b[^>]*>.*?<\/\1>/si', '', $lastResponse['body'] ?? '');
        echo substr(html_entity_decode(strip_tags($body)), 0, 4000) . PHP_EOL;
        throw new RuntimeException($message);
    }
    echo 'OK ' . $message . PHP_EOL;
}

function request($path, $jar, $data = null, $multipart = false)
{
    global $base, $lastResponse;
    $curl = curl_init($base . $path);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_COOKIEJAR => $jar,
        CURLOPT_COOKIEFILE => $jar,
        CURLOPT_TIMEOUT => 15,
    ]);
    if ($data !== null) {
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $multipart ? $data : http_build_query($data));
    }
    $response = curl_exec($curl);
    if ($response === false) {
        throw new RuntimeException(curl_error($curl));
    }
    $size = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
    $lastResponse = [
        'status' => curl_getinfo($curl, CURLINFO_RESPONSE_CODE),
        'headers' => substr($response, 0, $size),
        'body' => substr($response, $size),
    ];
    return $lastResponse;
}

function token($path, $jar)
{
    $response = request($path, $jar);
    if (!preg_match('/name="csrf" value="([a-f0-9]+)"/', $response['body'], $matches)) {
        throw new RuntimeException('Jeton CSRF introuvable sur ' . $path . ' : ' . $response['status']);
    }
    return $matches[1];
}

function login($email, $jar)
{
    global $password;
    if (is_file($jar)) {
        unlink($jar);
    }
    return request('/login', $jar, [
        'csrf' => token('/login', $jar),
        'email' => $email,
        'mot_de_passe' => $password,
    ]);
}


putenv('LOCATION_DATABASE=' . $database);
putenv('LOCATION_MAILER_DSN=null://null');
$socket = stream_socket_server('tcp://127.0.0.1:0');
$address = stream_socket_get_name($socket, false);
fclose($socket);
$base = 'http://' . $address;
$process = proc_open([PHP_BINARY, '-S', $address, '-t', $root . '/public'], [0 => ['pipe', 'r'], 1 => ['file', $directory . '/server.log', 'a'], 2 => ['file', $directory . '/server.log', 'a']], $pipes, $root);
fclose($pipes[0]);
$client = $directory . '/client.cookies';
$guest = $directory . '/guest.cookies';
try {
    for ($attempt = 0; $attempt < 50; $attempt++) {
        $ready = @fsockopen('127.0.0.1', (int) substr(strrchr($address, ':'), 1));
        if ($ready) { fclose($ready); break; }
        usleep(100000);
    }
    $registration = ['csrf' => token('/register', $client), 'nom' => 'Test', 'prenom' => 'Email', 'email' => 'client@example.test', 'mot_de_passe' => $password];
    check(request('/register', $client, $registration)['status'] === 303, 'Inscription avec envoi du message');
    $user = (new App\Model\User($db))->getByEmail('client@example.test');
    check((int) $user->email_verifie === 0, 'Adresse initialement non verifiee');
    $initialToken = (new App\Model\AuthToken($db))->createVerification($user);
    login('client@example.test', $client);
    check(request('/client', $client)['status'] === 303, 'Acces metier limite avant verification');
    check(request('/verification-email', $guest)['status'] === 303, 'Page de verification protegee par connexion');
    $mailToken = token('/verification-email', $client);
    check(request('/resend-verification', $client, [])['status'] === 403, 'Renvoi protege par CSRF');
    check(request('/resend-verification', $client, ['csrf' => $mailToken])['status'] === 303, 'Renvoi possible');
    check(request('/verify-email?token=' . $initialToken, $guest)['status'] === 400, 'Ancien lien invalide apres renvoi');
    $verificationToken = (new App\Model\AuthToken($db))->createVerification($user);
    check(request('/verify-email?token=' . $verificationToken, $guest)['status'] === 303, 'Verification au clic');
    $verified = (new App\Model\User($db))->getById($user->id);
    check((int) $verified->email_verifie === 1 && $verified->email_verified_at, 'Statut et date sauvegardes');
    check(request('/verify-email?token=' . $verificationToken, $guest)['status'] === 400, 'Lien a usage unique');
    check(request('/client', $client)['status'] === 200, 'Acces metier debloque');
    $db->prepare("UPDATE auth_tokens SET created_at = '2000-01-01 00:00:00' WHERE user_id = ?")->execute([$user->id]);
    $resetResponse = request('/reinit-password', $guest, [
        'csrf' => token('/reinit-password', $guest),
        'email' => $user->email,
    ]);
    check($resetResponse['status'] === 200, 'Envoi du lien de reinitialisation');
    $resetToken = (new App\Model\AuthToken($db))->eq('user_id', $user->id)->eq('type', 'RESET_PASSWORD')->find();
    check(!empty($resetToken->id), 'Jeton de reinitialisation cree');
    $csrf = token('/profil', $client);
    check(request('/profile/change-email', $client, ['csrf' => $csrf, 'nouvel_email' => 'nouvelle@example.test'])['status'] === 303, 'Demande de changement');
    $waiting = (new App\Model\User($db))->getById($user->id);
    check($waiting->email === 'client@example.test' && $waiting->pending_email === 'nouvelle@example.test', 'Ancienne adresse conservee');
    check((new App\Model\User($db))->login('client@example.test', $password) !== null, 'Ancienne adresse encore utilisable');
    $pendingToken = (new App\Model\AuthToken($db))->createVerification($waiting);
    request('/profile/change-email', $client, ['csrf' => $csrf, 'nouvel_email' => 'finale@example.test']);
    check(request('/verify-email?token=' . $pendingToken, $guest)['status'] === 400, 'Lien de changement remplace refuse');
    $finalToken = (new App\Model\AuthToken($db))->createVerification($waiting);
    check(request('/verify-email?token=' . $finalToken, $guest)['status'] === 303, 'Confirmation du changement');
    $changed = (new App\Model\User($db))->getById($user->id);
    check($changed->email === 'finale@example.test' && $changed->pending_email === null && (int) $changed->email_verifie === 1, 'Nouvelle adresse remplacee uniquement apres confirmation');
    $expired = (new App\Model\AuthToken($db))->createVerification($changed);
    $record = (new App\Model\AuthToken($db))->eq('token_hash', hash('sha256', $expired))->find();
    $record->expires_at = '2000-01-01 00:00:00';
    $record->update();
    check(request('/verify-email?token=' . $expired, $guest)['status'] === 400, 'Expiration du lien verifiee');
    check(request('/verify-email?token[]=incorrect', $guest)['status'] === 400, 'Jeton mal forme refuse');
    echo 'Les six points de verification email sont valides.' . PHP_EOL;
} finally {
    proc_terminate($process);
    proc_close($process);
    putenv('LOCATION_DATABASE');
    putenv('LOCATION_MAILER_DSN');
    $db = null;
    foreach (glob($directory . '/*') as $file) { @unlink($file); }
    @rmdir($directory);
}
