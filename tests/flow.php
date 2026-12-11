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

$agents = [];
foreach (['agent', 'autre-agent', 'admin', 'autre-client'] as $name) {
    $user = new App\Model\User($db);
    $user->nom = 'Test';
    $user->prenom = $name;
    $user->email = $name . '@example.test';
    $user->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
    $user->email_verifie = 1;
    $user->role = $name === 'admin' ? 'ADMIN' : ($name === 'autre-client' ? 'CLIENT' : 'AGENT');
    $user->insert();
    $agents[$name] = $user;
}

$socket = stream_socket_server('tcp://127.0.0.1:0');
$address = stream_socket_get_name($socket, false);
fclose($socket);
$base = 'http://' . $address;
putenv('LOCATION_DATABASE=' . $database);
putenv('LOCATION_MAILER_DSN=null://null');
$process = proc_open([PHP_BINARY, '-S', $address, '-t', $root . '/public'], [
    0 => ['pipe', 'r'],
    1 => ['file', $directory . '/server.log', 'a'],
    2 => ['file', $directory . '/server.log', 'a'],
], $pipes, $root);
fclose($pipes[0]);
$guest = $directory . '/guest.cookies';
$client = $directory . '/client.cookies';
$agent = $directory . '/agent.cookies';
$other = $directory . '/other.cookies';
$admin = $directory . '/admin.cookies';
$checksPassed = false;
$uploadedPaths = [];

try {
    $paginationWindow = pagination_pages(10, 40);
    check(count($paginationWindow) === 6 && $paginationWindow[0] === 8 && $paginationWindow[5] === 13, 'Pagination limitée à six numéros et centrée sur la page courante');
    $db->exec("INSERT INTO type_biens (code, libelle) VALUES ('DUPLEX', 'Duplex')");
    check((new App\Model\TypeBien($db))->isValid('DUPLEX'), 'Types de biens lus en base');
    $command = proc_open([PHP_BINARY, $root . '/tools/create-agent.php'], [
        0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w'],
    ], $commandPipes, $root);
    fwrite($commandPipes[0], "Premier\nAgent\npremier-agent@example.test\n\n" . $password . "\n");
    fclose($commandPipes[0]);
    $commandOutput = stream_get_contents($commandPipes[1]);
    fclose($commandPipes[1]);
    fclose($commandPipes[2]);
    $commandStatus = proc_close($command);
    $createdAgent = (new App\Model\User($db))->eq('email', 'premier-agent@example.test')->find();
    check($commandStatus === 0 && $createdAgent->role === 'AGENT' && password_verify($password, $createdAgent->mot_de_passe), 'Création du premier agent en ligne de commande');
    for ($attempt = 0; $attempt < 50; $attempt++) {
        $ready = @fsockopen('127.0.0.1', (int) substr(strrchr($address, ':'), 1));
        if ($ready) {
            fclose($ready);
            break;
        }
        usleep(100000);
    }
    check(request('/', $guest)['status'] === 200, 'Catalogue public');
    check(request('/assets/css/style.css', $guest)['status'] === 200, 'Feuille de style accessible');
    check(request('/assets/images/property.svg', $guest)['status'] === 200, 'Illustration accessible');
    $response = request('/agent', $guest);
    check($response['status'] === 303 && strpos($response['headers'], 'Location: /login') !== false, 'Authentification obligatoire');
    check(request('/client/incidents', $guest, [])['status'] === 303, 'Authentification avant traitement des formulaires');
    check(request('/register', $guest, [])['status'] === 403, 'Protection CSRF');

    $registration = [
        'csrf' => token('/register', $client), 'nom' => 'Client', 'prenom' => '<script>test</script>',
        'email' => 'client@example.test', 'mot_de_passe' => $password, 'role' => 'ADMIN',
    ];
    $bad = $registration;
    $bad['email'] = 'incorrect';
    check(request('/register', $client, $bad)['status'] === 422, 'Validation inscription');
    check(request('/register', $client, $registration)['status'] === 303, 'Inscription client');
    $user = (new App\Model\User($db))->eq('email', 'client@example.test')->find();
    check($user->role === 'CLIENT' && (int) $user->email_verifie === 0 && password_verify($password, $user->mot_de_passe), 'Rôle imposé et mot de passe haché');
    $initialToken = (new App\Model\AuthToken($db))->createVerification($user);
    check(request('/register', $client, $registration)['status'] === 422, 'Email unique');
    check(request('/login', $client, ['csrf' => token('/login', $client), 'email' => $user->email, 'mot_de_passe' => 'incorrect'])['status'] === 422, 'Mot de passe incorrect refusé');
    $response = login($user->email, $client);
    check($response['status'] === 303 && strpos($response['headers'], 'Location: /client') !== false, 'Connexion et redirection client');
    check(request('/client', $client)['status'] === 303, 'Acces limite avant verification');
    check(request('/verification-email', $client)['status'] === 200, 'Page de verification accessible');
    check(request('/resend-verification', $client, [])['status'] === 403, 'Renvoi protege par CSRF');
    $mailToken = token('/verification-email', $client);
    check(request('/resend-verification', $client, ['csrf' => $mailToken])['status'] === 303, 'Renvoi du lien de verification');
    check(request('/verify-email?token=' . $initialToken, $guest)['status'] === 400, 'Ancien lien invalide apres renvoi');
    $verificationToken = (new App\Model\AuthToken($db))->createVerification($user);
    check(request('/verify-email?token=' . $verificationToken, $guest)['status'] === 303, 'Verification par clic sur le lien');
    $verifiedUser = (new App\Model\User($db))->getById($user->id);
    check((int) $verifiedUser->email_verifie === 1 && $verifiedUser->email_verified_at, 'Statut et date de verification enregistres');
    check(request('/verify-email?token=' . $verificationToken, $guest)['status'] === 400, 'Lien utilisable une seule fois');
    $response = request('/client', $client);
    check($response['status'] === 200 && strpos($response['body'], '&lt;script&gt;test&lt;/script&gt;') !== false, 'Dashboard client et échappement HTML');
    check(request('/agent', $client)['status'] === 403, 'Rôle client limité');
    $response = login('agent@example.test', $agent);
    check($response['status'] === 303 && strpos($response['headers'], 'Location: /agent') !== false, 'Connexion et redirection agent');
    check(request('/agent', $agent)['status'] === 200, 'Dashboard agent');
    foreach (['biens', 'visites', 'contrats', 'loyers', 'incidents'] as $screen) {
        check(request('/agent/' . $screen, $agent)['status'] === 200, 'Page agent : ' . $screen);
    }
    check(strpos(request('/agent', $agent)['body'], 'class="section-tabs"') === false, 'Navigation regroupée en haut');
    foreach (['logement', 'visites', 'loyers', 'incidents'] as $screen) {
        check(request('/client/' . $screen, $client)['status'] === 200, 'Page client : ' . $screen);
    }
    check(strpos(request('/agent/biens/nouveau', $agent)['body'], 'Duplex') !== false, 'Nouveau type disponible dans le formulaire');
    $bienData = [
        'csrf' => token('/agent/biens/nouveau', $agent), 'titre' => 'Appartement <script>test</script>',
        'description' => 'Une description de test', 'type_bien' => 'APPARTEMENT', 'quartier' => 'Analakely',
        'adresse' => '12 rue de test', 'surface_m2' => '75', 'nb_pieces' => '3',
        'loyer_mensuel' => '650000', 'caution' => '650000', 'meuble' => '1',
        'url_photo' => 'https://example.test/photo.jpg', 'agent_id' => $agents['autre-agent']->id,
    ];
    $bad = $bienData;
    $bad['surface_m2'] = '-1';
    check(request('/agent/biens', $agent, $bad)['status'] === 422, 'Validation création de bien');
    check(request('/agent/biens', $agent, $bienData)['status'] === 303, 'Publication du bien sans photo téléversée');
    $bien = (new App\Model\Bien($db))->eq('titre', $bienData['titre'])->find();
    check((int) $bien->agent_id === (int) $agents['agent']->id && $bien->statut === 'DISPONIBLE', 'Propriétaire du bien imposé par la session');
    check(count((new App\Model\BienPhoto($db))->eq('bien_id', $bien->id)->findAll()) === 0, 'Un lien HTTP n’est plus enregistré comme photo');
    $deleted = new App\Model\Bien($db);
    foreach (['agent_id', 'type_bien', 'quartier', 'adresse', 'surface_m2', 'nb_pieces', 'loyer_mensuel', 'caution'] as $field) {
        $deleted->$field = $bien->$field;
    }
    $deleted->titre = 'BIEN SUPPRIME';
    $deleted->reference = 'SUPPRIME';
    $deleted->statut = 'DISPONIBLE';
    $deleted->deleted_at = date('Y-m-d H:i:s');
    $deleted->insert();
    $response = request('/biens', $guest);
    check(strpos($response['body'], 'Appartement &lt;script&gt;test&lt;/script&gt;') !== false && strpos($response['body'], 'BIEN SUPPRIME') === false, 'Catalogue échappé et suppression logique respectée');
    check(strpos(request('/biens?quartier=Analakely&type_bien=APPARTEMENT&loyer_max=700000', $guest)['body'], 'Appartement &lt;script&gt;') !== false, 'Filtres combinés');
    check(strpos(request('/biens?loyer_max=500000', $guest)['body'], 'Appartement &lt;script&gt;') === false, 'Loyer maximum');
    check(strpos(request('/biens?quartier=Inconnu', $guest)['body'], 'Appartement &lt;script&gt;') === false, 'Filtre quartier');
    check(strpos(request('/biens?type_bien=VILLA', $guest)['body'], 'Appartement &lt;script&gt;') === false, 'Filtre type');
    check(request('/biens/' . $deleted->id, $guest)['status'] === 404, 'Détail supprimé inaccessible');
    check(request('/biens/999999', $guest)['status'] === 404, 'Bien inexistant');
    check(strpos(request('/biens/' . $bien->id, $guest)['body'], '/assets/images/property.svg') !== false, 'Illustration locale en absence de photo');
    $picture = imagecreatetruecolor(40, 30);
    imagefill($picture, 0, 0, imagecolorallocate($picture, 70, 110, 170));
    imagepng($picture, $directory . '/photo.png');
    file_put_contents($directory . '/fake.png', '<?php echo "test";');
    $uploadData = $bienData;
    $uploadData['photos[0]'] = new CURLFile($directory . '/fake.png', 'image/png', 'fake.png');
    check(request('/agent/biens/' . $bien->id, $agent, $uploadData, true)['status'] === 422, 'Fausse image refusée');
    $uploadData['photos[0]'] = new CURLFile($directory . '/photo.png', 'image/png', 'salon.png');
    $uploadData['photos[1]'] = new CURLFile($directory . '/photo.png', 'image/png', 'chambre.png');
    check(request('/agent/biens/' . $bien->id, $agent, $uploadData, true)['status'] === 303, 'Ajout de plusieurs photos locales');
    $savedPhotos = (new App\Model\BienPhoto($db))->getByBienIdList($bien->id);
    check(count($savedPhotos) === 2, 'Deux photos liées au même bien');
    foreach ($savedPhotos as $photo) {
        $uploadedPaths[] = $root . '/public/' . $photo->url_photo;
        check(is_file($root . '/public/' . $photo->url_photo), 'Photo enregistrée dans uploads');
    }
    check(strpos(request('/biens/' . $bien->id, $guest)['body'], $savedPhotos[0]->url_photo) !== false, 'Galerie avec les photos locales');
    $tooMany = $bienData;
    for ($index = 0; $index < 11; $index++) {
        $tooMany['photos[' . $index . ']'] = new CURLFile($directory . '/photo.png', 'image/png', 'photo.png');
    }
    check(request('/agent/biens', $agent, $tooMany, true)['status'] === 422, 'Plus de dix photos refusées côté serveur');
    $replace = $bienData;
    $replace['remove_photos[]'] = (string) $savedPhotos[0]->id;
    $replace['photos[0]'] = new CURLFile($directory . '/photo.png', 'image/png', 'nouveau-salon.png');
    check(request('/agent/biens/' . $bien->id, $agent, $replace, true)['status'] === 303, 'Ajout et retrait de photos pendant la même modification');
    check(!is_file($root . '/public/' . $savedPhotos[0]->url_photo), 'Ancienne photo supprimée du disque');
    $remaining = (new App\Model\BienPhoto($db))->getByBienIdList($bien->id);
    check(count($remaining) === 2 && (int) $remaining[0]->est_principale === 1, 'Une couverture conservée après suppression');
    foreach ($remaining as $photo) {
        $uploadedPaths[] = $root . '/public/' . $photo->url_photo;
    }
    login('autre-agent@example.test', $other);
    $foreignEdit = $uploadData;
    $foreignEdit['csrf'] = token('/agent', $other);
    check(request('/agent/biens/' . $bien->id, $other, $foreignEdit, true)['status'] === 403, 'Modification par un agent tiers refusée');

    $visitData = [
        'csrf' => token('/biens/' . $bien->id, $client), 'date_visite' => date('Y-m-d\TH:i', time() + 86400),
        'message_client' => 'Disponible demain', 'client_id' => $agents['autre-client']->id,
    ];
    $bad = $visitData;
    $bad['date_visite'] = '2026-02-30T12:00';
    check(request('/client/biens/' . $bien->id . '/visites', $client, $bad)['status'] === 422, 'Date de visite invalide refusée');
    check(request('/client/biens/' . $bien->id . '/visites', $client, $visitData)['status'] === 303, 'Demande de visite');
    $visite = (new App\Model\Visite($db))->eq('bien_id', $bien->id)->find();
    check((int) $visite->client_id === (int) $user->id && $visite->statut === 'EN_ATTENTE', 'Client de la visite imposé par la session');
    $historiqueVisite = (new App\Model\HistoriqueStatutVisite($db))->getByVisiteId($visite->id);
    check(
        count($historiqueVisite) === 1
            && $historiqueVisite[0]->ancien_statut === null
            && $historiqueVisite[0]->nouveau_statut === 'EN_ATTENTE',
        'Historique initial de visite : aucun statut vers en attente'
    );
    check(request('/client/biens/' . $bien->id . '/visites', $client, $visitData)['status'] === 409, 'Demande de visite en doublon refusée');
    login('autre-agent@example.test', $other);
    $otherToken = token('/agent', $other);
    check(request('/agent/visites/' . $visite->id . '/confirmer', $other, ['csrf' => $otherToken])['status'] === 403, 'Agent tiers ne peut pas confirmer');
    $agentToken = token('/agent', $agent);
    check(request('/agent/visites/' . $visite->id . '/contrat', $agent)['status'] === 409, 'Bail avant confirmation refusé');
    check(request('/agent/visites/' . $visite->id . '/confirmer', $agent, ['csrf' => $agentToken])['status'] === 303, 'Confirmation de visite');
    check((new App\Model\Visite($db))->find($visite->id)->statut === 'CONFIRMEE', 'Statut de visite confirmé');
    $historiqueVisite = (new App\Model\HistoriqueStatutVisite($db))->getByVisiteId($visite->id);
    check(
        count($historiqueVisite) === 2
            && $historiqueVisite[0]->ancien_statut === null
            && $historiqueVisite[0]->nouveau_statut === 'EN_ATTENTE'
            && $historiqueVisite[1]->ancien_statut === 'EN_ATTENTE'
            && $historiqueVisite[1]->nouveau_statut === 'CONFIRMEE',
        'Transition initiale conservée avant la confirmation'
    );
    check(request('/agent/visites/' . $visite->id . '/contrat', $other)['status'] === 403, 'Agent tiers ne peut pas créer le bail');
    $contratData = [
        'csrf' => token('/agent/visites/' . $visite->id . '/contrat', $agent),
        'date_debut' => date('Y-m-d'), 'jour_echeance' => '28', 'loyer_fixe' => '650000', 'caution_versee' => '650000',
    ];
    $bad = $contratData;
    $bad['jour_echeance'] = '31';
    check(request('/agent/visites/' . $visite->id . '/contrat', $agent, $bad)['status'] === 422, 'Validation jour d’échéance');
    $db->exec("CREATE TRIGGER test_fail_payment BEFORE INSERT ON paiements_loyers BEGIN SELECT RAISE(ABORT, 'test rollback'); END");
    check(request('/agent/visites/' . $visite->id . '/contrat', $agent, $contratData)['status'] === 500, 'Erreur simulée sur première échéance');
    check(count((new App\Model\Contrat($db))->findAll()) === 0 && (new App\Model\Bien($db))->find($bien->id)->statut === 'DISPONIBLE', 'Transaction intégralement annulée');
    $db->exec('DROP TRIGGER test_fail_payment');
    check(request('/agent/visites/' . $visite->id . '/contrat', $agent, $contratData)['status'] === 303, 'Création du contrat');
    $contrat = (new App\Model\Contrat($db))->eq('bien_id', $bien->id)->find();
    $loyer = (new App\Model\PaiementLoyer($db))->eq('contrat_id', $contrat->id)->find();
    check($contrat->statut === 'ACTIF' && $contrat->numero_bail && (new App\Model\Bien($db))->find($bien->id)->statut === 'LOUE', 'Bail actif et bien loué');
    check(request('/agent/biens/' . $bien->id . '/supprimer', $agent, ['csrf' => $agentToken])['status'] === 409, 'Archivage avec bail actif refusé');
    check($loyer->mois_concerne === date('Y-m') && $loyer->statut === 'EN_ATTENTE' && (float) $loyer->montant === 650000.0, 'Première échéance du mois courant');
    check(request('/agent/visites/' . $visite->id . '/contrat', $agent, $contratData)['status'] === 409, 'Double bail refusé');
    check(strpos(request('/biens', $guest)['body'], 'Appartement &lt;script&gt;') === false, 'Bien loué retiré du catalogue');
    check(request('/client', $client)['status'] === 200 && request('/agent', $agent)['status'] === 200, 'Tableaux de bord avec contrat');
    $emptyAgentDashboard = request('/agent', $agent);
    check(strpos($emptyAgentDashboard['body'], 'Aucun loyer encaissé en ' . date('Y') . '.') !== false, 'État vide du graphique des paiements');
    $loyer->date_echeance = date('Y-m-d', time() - 86400);
    $loyer->update();
    request('/agent', $agent);
    check((new App\Model\PaiementLoyer($db))->find($loyer->id)->statut === 'EN_RETARD', 'Détection des loyers en retard');
    login('autre-client@example.test', $other);
    $otherToken = token('/client', $other);
    check(request('/client/loyers/' . $loyer->id . '/payer', $other, ['csrf' => $otherToken, 'mode_paiement' => 'VIREMENT'])['status'] === 403, 'Client tiers ne peut pas payer ce loyer');
    $clientToken = token('/client', $client);
    check(request('/client/loyers/' . $loyer->id . '/payer', $client, ['csrf' => $clientToken, 'mode_paiement' => 'CARTE'])['status'] === 422, 'Mode de paiement invalide refusé');
    check(request('/client/loyers/' . $loyer->id . '/payer', $client, ['csrf' => $clientToken, 'mode_paiement' => 'MOBILE_MONEY'])['status'] === 303, 'Règlement du loyer');
    $paid = (new App\Model\PaiementLoyer($db))->find($loyer->id);
    check($paid->statut === 'PAYE' && $paid->date_paiement && $paid->mode_paiement === 'MOBILE_MONEY', 'Date et mode de paiement enregistrés');
    $currentMonth = new DateTimeImmutable('first day of this month');
    $previousMonth = $currentMonth->modify('-1 month');
    $olderMonth = $currentMonth->modify('-2 months');
    $lastYearMonth = $currentMonth->modify('-12 months');
    $historyPayment = $db->prepare('INSERT INTO paiements_loyers (contrat_id, mois_concerne, montant, date_echeance, date_paiement, mode_paiement, statut) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $historyPayment->execute([
        $contrat->id,
        $previousMonth->format('Y-m'),
        200000,
        $previousMonth->setDate((int) $previousMonth->format('Y'), (int) $previousMonth->format('n'), 28)->format('Y-m-d'),
        $previousMonth->setDate((int) $previousMonth->format('Y'), (int) $previousMonth->format('n'), 15)->format('Y-m-d') . ' 12:00:00',
        'VIREMENT',
        'PAYE',
    ]);
    $historyPayment->execute([
        $contrat->id,
        $olderMonth->format('Y-m'),
        900000,
        $olderMonth->setDate((int) $olderMonth->format('Y'), (int) $olderMonth->format('n'), 28)->format('Y-m-d'),
        null,
        null,
        'EN_ATTENTE',
    ]);
    $historyPayment->execute([
        $contrat->id,
        $lastYearMonth->format('Y-m'),
        300000,
        $lastYearMonth->setDate((int) $lastYearMonth->format('Y'), (int) $lastYearMonth->format('n'), 28)->format('Y-m-d'),
        $lastYearMonth->setDate((int) $lastYearMonth->format('Y'), (int) $lastYearMonth->format('n'), 15)->format('Y-m-d') . ' 12:00:00',
        'VIREMENT',
        'PAYE',
    ]);
    $monthlyPayments = (new App\Model\PaiementLoyer($db))->getMonthlyPaidAmountsForAgent($agents['agent']->id, (int) $currentMonth->format('Y'));
    $monthlyTotals = [];
    foreach ($monthlyPayments as $month) {
        $monthlyTotals[$month->month] = $month->total;
    }
    check(
        count($monthlyPayments) === 12
            && $monthlyTotals[$currentMonth->format('Y-m')] === 650000.0
            && $monthlyTotals[$previousMonth->format('Y-m')] === 200000.0
            && $monthlyTotals[$olderMonth->format('Y-m')] === 0.0
            && !isset($monthlyTotals[$lastYearMonth->format('Y-m')]),
        'Évolution annuelle complète, paiements non réglés et hors période exclus'
    );
    $previousYearPayments = (new App\Model\PaiementLoyer($db))->getMonthlyPaidAmountsForAgent($agents['agent']->id, (int) $lastYearMonth->format('Y'));
    $previousYearTotal = 0.0;
    foreach ($previousYearPayments as $month) {
        $previousYearTotal += $month->total;
    }
    check(count($previousYearPayments) === 12 && $previousYearTotal === 300000.0, 'Sélection d’une autre année civile');
    $otherAgentMonths = (new App\Model\PaiementLoyer($db))->getMonthlyPaidAmountsForAgent($agents['autre-agent']->id, (int) $currentMonth->format('Y'));
    $otherAgentTotal = 0.0;
    foreach ($otherAgentMonths as $month) {
        $otherAgentTotal += $month->total;
    }
    check(count($otherAgentMonths) === 12 && $otherAgentTotal === 0.0, 'Évolution des paiements limitée à l’agent connecté');
    $agentDashboard = request('/agent', $agent);
    check(
        strpos($agentDashboard['body'], 'Évolution des loyers encaissés') !== false
            && strpos($agentDashboard['body'], 'name="annee"') !== false
            && substr_count($agentDashboard['body'], 'class="payment-chart-column"') === 12,
        'Graphique annuel et sélecteur d’année affichés'
    );
    $previousYearDashboard = request('/agent?annee=' . $lastYearMonth->format('Y'), $agent);
    check(
        strpos($previousYearDashboard['body'], 'Montants enregistrés mois par mois en ' . $lastYearMonth->format('Y') . '.') !== false
            && strpos($previousYearDashboard['body'], '300 000 Ar') !== false,
        'Graphique filtré sur l’année demandée'
    );
    check(request('/agent?annee=' . ((int) date('Y') + 1), $agent)['status'] === 422, 'Année future refusée');
    check(request('/client/loyers/' . $loyer->id . '/payer', $client, ['csrf' => $clientToken, 'mode_paiement' => 'VIREMENT'])['status'] === 409, 'Double paiement refusé');
    $incidentData = ['csrf' => $clientToken, 'contrat_id' => $contrat->id, 'titre' => 'Fuite <script>test</script>', 'description' => 'Sous l’évier', 'priorite' => 'URGENTE'];
    $bad = $incidentData;
    $bad['csrf'] = $otherToken;
    check(request('/client/incidents', $other, $bad)['status'] === 403, 'Client tiers ne peut pas signaler sur ce contrat');
    check(request('/client/incidents', $client, $incidentData)['status'] === 303, 'Signalement d’incident');
    $incident = (new App\Model\Incident($db))->eq('contrat_id', $contrat->id)->find();
    check($incident->statut === 'OUVERT' && $incident->priorite === 'URGENTE', 'Incident ouvert et priorité conservée');
    login('autre-agent@example.test', $other);
    $otherToken = token('/agent', $other);
    check(request('/agent/incidents/' . $incident->id . '/resoudre', $other, ['csrf' => $otherToken, 'commentaire_resolution' => 'Test'])['status'] === 403, 'Agent tiers ne peut pas résoudre');
    check(request('/agent/incidents/' . $incident->id . '/resoudre', $agent, ['csrf' => $agentToken, 'commentaire_resolution' => 'Joint remplacé'])['status'] === 303, 'Résolution d’incident');
    $resolved = (new App\Model\Incident($db))->find($incident->id);
    check($resolved->statut === 'RESOLU' && $resolved->resolved_at && $resolved->commentaire_resolution === 'Joint remplacé', 'Résolution datée et commentée');
    $response = login('admin@example.test', $admin);
    check($response['status'] === 303 && strpos($response['headers'], 'Location: /agent') !== false && request('/agent', $admin)['status'] === 200, 'Accès administrateur au tableau de bord global');
    $adminProperties = request('/agent/biens', $admin);
    check(
        $adminProperties['status'] === 200
            && strpos($adminProperties['body'], 'Appartement &lt;script&gt;test&lt;/script&gt;') !== false
            && strpos($adminProperties['body'], 'agent Test') !== false,
        'Administrateur voit les biens de tous les agents'
    );
    $adminVisits = request('/agent/visites', $admin);
    check(
        $adminVisits['status'] === 200
            && strpos($adminVisits['body'], 'Appartement &lt;script&gt;test&lt;/script&gt;') !== false
            && strpos($adminVisits['body'], 'agent Test') !== false,
        'Administrateur voit les visites de tous les agents'
    );
    $adminContracts = request('/agent/contrats', $admin);
    check(
        $adminContracts['status'] === 200
            && strpos($adminContracts['body'], $contrat->numero_bail) !== false
            && strpos($adminContracts['body'], 'agent Test') !== false,
        'Administrateur voit les contrats de tous les agents'
    );
    $adminRents = request('/agent/loyers', $admin);
    check(
        $adminRents['status'] === 200
            && strpos($adminRents['body'], 'Appartement &lt;script&gt;test&lt;/script&gt;') !== false
            && strpos($adminRents['body'], 'agent Test') !== false
            && strpos($adminRents['body'], '<select id="admin-list-month" name="mois">') !== false
            && strpos($adminRents['body'], '<select id="admin-list-year" name="annee">') !== false,
        'Administrateur voit les loyers de tous les agents'
    );
    check(request('/client', $admin)['status'] === 403, 'Rôle administrateur distinct du rôle client');
    check(request('/admin/users', $agent)['status'] === 403, 'Gestion des comptes réservée à l’administrateur');
    check(request('/admin/users', $admin)['status'] === 200, 'Liste des utilisateurs');
    check(strpos(request('/admin/users?role=CLIENT&q=client', $admin)['body'], 'autre-agent@example.test') === false, 'Filtres de comptes par rôle et recherche');
    $adminToken = token('/admin/users', $admin);
    check(request('/admin/users/' . $agents['admin']->id . '/desactiver', $admin, ['csrf' => $adminToken])['status'] === 409, 'L’administrateur ne peut pas désactiver son propre compte');
    check(request('/profil', $client)['status'] === 200 && request('/profil/modifier', $client)['status'] === 200, 'Profil et paramètres du compte');
    check(request('/logout', $client, ['csrf' => $clientToken])['status'] === 303, 'Déconnexion');
    check(request('/client', $client)['status'] === 303, 'Session détruite');
    check(request('/logout', $guest)['status'] === 405, 'Déconnexion par POST uniquement');
    check(request('/biens?loyer_max%5B%5D=1', $guest)['status'] === 200, 'Paramètre GET mal formé maîtrisé');
    $bienData['type_bien'] = 'DUPLEX';
    $bienData['titre'] = 'Duplex depuis la table des types';
    check(request('/agent/biens', $agent, $bienData)['status'] === 303, 'Publication avec un type ajouté en base');
    $archive = (new App\Model\Bien($db))->eq('titre', $bienData['titre'])->find();
    check(request('/agent/biens/' . $archive->id . '/supprimer', $agent)['status'] === 200, 'Page de confirmation avant archivage');
    check(request('/agent/biens/' . $archive->id . '/supprimer', $agent, ['csrf' => $agentToken])['status'] === 303, 'Archivage confirmé');
    check((new App\Model\Bien($db))->find($archive->id)->deleted_at !== null, 'Suppression logique conservant les données');
    $adminArchivedProperties = request('/agent/biens', $admin);
    check(
        strpos($adminArchivedProperties['body'], 'Duplex depuis la table des types') !== false
            && strpos($adminArchivedProperties['body'], 'Archivé le') !== false,
        'Administrateur voit aussi les biens archivés'
    );
    check(request('/page-inconnue', $guest)['status'] === 404, 'Page introuvable personnalisée');
    for ($index = 0; $index < 8; $index++) {
        $data = $bienData;
        $data['titre'] = 'Pagination ' . $index;
        $data['loyer_mensuel'] = 100000 + $index * 10000;
        (new App\Model\Bien($db))->createBien($agents['agent']->id, $data);
    }
    $pageOne = request('/biens?q=Pagination&tri=loyer_asc', $guest);
    check(substr_count($pageOne['body'], 'class="property-card card"') === 6, 'Pagination SQL : six biens par page');
    $pageTwo = request('/biens?q=Pagination&tri=loyer_asc&page=2', $guest);
    check(substr_count($pageTwo['body'], 'class="property-card card"') === 2, 'Seconde page sans doublons');
    check(strpos($pageOne['body'], 'Pagination 0') < strpos($pageOne['body'], 'Pagination 1'), 'Tri par loyer croissant');
    check(strpos(request('/biens?q=Introuvable', $guest)['body'], 'class="property-card card"') === false, 'Recherche côté serveur');

    $adminListMonth = date('m');
    $adminListYear = date('Y');
    for ($index = 1; $index <= 11; $index++) {
        $number = sprintf('%02d', $index);
        $listClient = new App\Model\User($db);
        $listClient->nom = 'Rabe';
        $listClient->prenom = 'Client ' . $number;
        $listClient->email = 'admin-list-client-' . $number . '@example.test';
        $listClient->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
        $listClient->role = 'CLIENT';
        $listClient->insert();

        $listBien = new App\Model\Bien($db);
        $listBien->createBien($agents['agent']->id, [
            'titre' => 'AdminFilter ' . $number,
            'description' => 'Bien de test pour la pagination administrateur',
            'type_bien' => 'APPARTEMENT',
            'quartier' => 'Analakely',
            'adresse' => 'Rue de test ' . $number,
            'surface_m2' => '60',
            'nb_pieces' => '2',
            'meuble' => '0',
            'loyer_mensuel' => (string) (700000 + $index * 1000),
            'caution' => '700000',
        ]);
        $listBien->markLoue();

        $listVisite = new App\Model\Visite($db);
        $listVisite->createVisite(
            $listBien->id,
            $listClient->id,
            (new DateTimeImmutable())->modify('+' . $index . ' days')->format('Y-m-d\TH:i'),
            'Visite de test'
        );

        $listContrat = (new App\Model\Contrat($db))->createContrat(
            $listBien->id,
            $listClient->id,
            $agents['agent']->id,
            date('Y-m-d'),
            5,
            700000 + $index * 1000,
            700000
        );
        $listLoyer = (new App\Model\PaiementLoyer($db))->createLoyer($listContrat->id, $listContrat->loyer_fixe, 5);
        $listLoyer->markPaye('VIREMENT');
    }

    $adminListCases = [
        ['/agent/biens', ['q' => 'AdminFilter', 'statut' => 'LOUE', 'page' => 2]],
        ['/agent/visites', ['q' => 'AdminFilter', 'statut' => 'EN_ATTENTE', 'page' => 2]],
        ['/agent/contrats', ['q' => 'AdminFilter', 'statut' => 'ACTIF', 'page' => 2]],
        ['/agent/loyers', ['q' => 'AdminFilter', 'statut' => 'PAYE', 'mois' => $adminListMonth, 'annee' => $adminListYear, 'page' => 2]],
        ['/agent/loyers', ['q' => 'AdminFilter', 'statut' => 'PAYE', 'mois' => $adminListMonth, 'page' => 2]],
        ['/agent/loyers', ['q' => 'AdminFilter', 'statut' => 'PAYE', 'annee' => $adminListYear, 'page' => 2]],
    ];
    foreach ($adminListCases as [$path, $query]) {
        $response = request($path . '?' . http_build_query($query), $admin);
        check(
            $response['status'] === 200
                && substr_count($response['body'], '<tbody>') === 1
                && substr_count($response['body'], '<tr>') === 2
                && strpos($response['body'], 'AdminFilter 01') !== false
                && strpos($response['body'], '11 résultats') !== false
                && strpos($response['body'], 'statut=') !== false,
            'Filtres et pagination administrateur : ' . basename($path)
        );
    }
    $agentListCases = [
        ['/agent/biens', ['q' => 'AdminFilter', 'statut' => 'LOUE', 'page' => 2]],
        ['/agent/visites', ['q' => 'AdminFilter', 'statut' => 'EN_ATTENTE', 'page' => 2]],
        ['/agent/contrats', ['q' => 'AdminFilter', 'statut' => 'ACTIF', 'page' => 2]],
        ['/agent/loyers', ['q' => 'AdminFilter', 'statut' => 'PAYE', 'mois' => $adminListMonth, 'annee' => $adminListYear, 'page' => 2]],
        ['/agent/loyers', ['q' => 'AdminFilter', 'statut' => 'PAYE', 'mois' => $adminListMonth, 'page' => 2]],
        ['/agent/loyers', ['q' => 'AdminFilter', 'statut' => 'PAYE', 'annee' => $adminListYear, 'page' => 2]],
    ];
    foreach ($agentListCases as [$path, $query]) {
        $response = request($path . '?' . http_build_query($query), $agent);
        check(
            $response['status'] === 200
                && substr_count($response['body'], '<tbody>') === 1
                && substr_count($response['body'], '<tr>') === 2
                && strpos($response['body'], 'AdminFilter 01') !== false
                && strpos($response['body'], '11 résultats') !== false
                && strpos($response['body'], 'statut=') !== false,
            'Filtres et pagination agent : ' . basename($path)
        );
    }

    login('client@example.test', $client);
    $changeToken = token('/profil', $client);
    check(request('/profile/change-email', $client, ['csrf' => $changeToken, 'nouvel_email' => 'nouvelle@example.test'])['status'] === 303, 'Nouvelle adresse mise en attente');
    $waitingUser = (new App\Model\User($db))->getById($user->id);
    check($waitingUser->email === 'client@example.test' && $waitingUser->pending_email === 'nouvelle@example.test', 'Ancienne adresse conservee avant confirmation');
    check((new App\Model\User($db))->login('client@example.test', $password) !== null, 'Ancienne adresse utilisable pour se connecter');
    $pendingToken = (new App\Model\AuthToken($db))->createVerification($waitingUser);
    request('/profile/change-email', $client, ['csrf' => $changeToken, 'nouvel_email' => 'finale@example.test']);
    check(request('/verify-email?token=' . $pendingToken, $guest)['status'] === 400, 'Lien de changement remplace refuse');
    $finalToken = (new App\Model\AuthToken($db))->createVerification($waitingUser);
    check(request('/verify-email?token=' . $finalToken, $guest)['status'] === 303, 'Confirmation de la nouvelle adresse');
    $changedUser = (new App\Model\User($db))->getById($user->id);
    check($changedUser->email === 'finale@example.test' && $changedUser->pending_email === null && (int) $changedUser->email_verifie === 1, 'Remplacement uniquement apres confirmation');
    $expiredToken = (new App\Model\AuthToken($db))->createVerification($changedUser);
    $record = (new App\Model\AuthToken($db))->eq('token_hash', hash('sha256', $expiredToken))->find();
    $record->expires_at = '2000-01-01 00:00:00';
    $record->update();
    check(request('/verify-email?token=' . $expiredToken, $guest)['status'] === 400, 'Lien expire refuse');
    $checksPassed = true;
    echo PHP_EOL . 'Parcours complet validé sur une base temporaire.' . PHP_EOL;
} finally {
    proc_terminate($process);
    proc_close($process);
    if (!$checksPassed) {
        echo PHP_EOL . file_get_contents($directory . '/server.log');
    }
    $db = null;
    foreach ($uploadedPaths as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    putenv('LOCATION_DATABASE');
    putenv('LOCATION_MAILER_DSN');
    foreach (glob($directory . '/*') as $file) {
        @unlink($file);
    }
    @rmdir($directory);
}
