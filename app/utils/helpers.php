<?php

function base_url($path = '')
{
    $base = Flight::get('flight.base_url');
    return rtrim($base ?: Flight::request()->base, '/') . '/' . ltrim($path, '/');
}

function absolute_url($path = '')
{
    return rtrim((string) Flight::get('app.url'), '/') . base_url($path);
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function page($view, $data = [], $status = 200)
{
    Flight::response()->status($status);
    Flight::render($view, $data, 'content');
    Flight::render('layout', $data);
}

function simulerEnvoiEmail(string $destinataire, string $sujet, string $message): void
{
    $dossier = __DIR__ . '/../../storage';
    if (!is_dir($dossier)) {
        mkdir($dossier, 0777, true);
    }

    $ligne = sprintf(
        "[%s] DESTINATAIRE: %s | OBJET: %s\n%s\n%s\n",
        date('Y-m-d H:i:s'),
        $destinataire,
        $sujet,
        $message,
        str_repeat('=', 60)
    );

    file_put_contents($dossier . '/mails.log', $ligne, FILE_APPEND);
}

function redirect_to($path)
{
    $key = Flight::get('request_once_key');
    if ($key) {
        $_SESSION['requests'][$key] = $path;
    }
    Flight::response()->clearBody()->status(303)->header('Location', base_url($path))->send();
    exit;
}

function stop_request($status, $message)
{
    $knownMessages = [
        'Lien invalide, expiré ou déjà utilisé.' => 'error.token_invalid',
        'Ce compte est indisponible.' => 'error.account_unavailable',
        'Ce lien ne correspond plus à votre adresse.' => 'error.email_link_mismatch',
        'Ce lien a déjà été utilisé.' => 'error.token_used',
        'Ce lien est invalide ou a expiré' => 'error.token_expired',
        'Visite introuvable.' => 'error.visit_not_found',
        'Ce bien ne vous appartient pas.' => 'error.not_owner',
        'Ce client est indisponible.' => 'error.client_unavailable',
        'Cette transition de statut n’est pas autorisée.' => 'error.status_transition_invalid',
        'Le bien ou le client possède déjà un contrat actif.' => 'error.active_contract_exists',
        'Cette visite ne permet plus de créer un bail.' => 'error.lease_not_allowed',
        'Un contrat actif est lié à ce bien.' => 'error.active_contract_property',
        'Ce bien est loué ou possède des contrats. Vous pouvez seulement l’archiver.' => 'error.property_only_archive',
        'Rôle invalide.' => 'error.invalid_role',
        'Cette adresse email est deja utilisee.' => 'profile.email_taken',
    ];
    if (isset($knownMessages[$message])) {
        $message = traduire($knownMessages[$message]);
    }
    page('error', ['title' => traduire('common.action_impossible'), 'message' => $message], $status);
    Flight::response()->send();
    exit;
}

function flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function input($key, $default = '')
{
    $value = $_POST[$key] ?? $default;
    return is_string($value) ? trim($value) : '';
}

function query_input($key)
{
    $value = $_GET[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function pagination_pages($currentPage, $totalPages, $visiblePages = 5)
{
    $totalPages = max(1, (int) $totalPages);
    $visiblePages = min($totalPages, max(1, (int) $visiblePages));
    $currentPage = min($totalPages, max(1, (int) $currentPage));
    $startPage = max(1, min($currentPage - (int) floor(($visiblePages - 1) / 2), $totalPages - $visiblePages + 1));

    return range($startPage, $startPage + $visiblePages - 1);
}

function dashboard_path()
{
    // return ($_SESSION['role'] ?? '') === 'CLIENT' ? '/client' : '/agent';
    $path = "";
    if ($_SESSION['role'] === 'CLIENT') {
        $path = '/client';
    } else if ($_SESSION['role'] === 'AGENT') {
        $path = '/agent';
    } else if ($_SESSION['role'] === 'ADMIN') {
        $path = '/admin';
    }
    return $path;
}

function money($value)
{
    return number_format((float) $value, 0, ',', ' ') . ' Ar';
}

function display_date($value, $withTime = false)
{
    if (!$value) {
        return '—';
    }

    $langue = $_SESSION['langue'] ?? 'fr';
    $format = $langue === 'en'
        ? ($withTime ? 'm/d/Y g:i A' : 'm/d/Y')
        : ($withTime ? ($langue === 'mg' ? 'd/m/Y amin’ny H:i' : 'd/m/Y à H:i') : 'd/m/Y');
    return date($format, strtotime($value));
}

function display_month($value)
{
    if (!is_string($value) || !preg_match('/\A(\d{4})-(0[1-9]|1[0-2])\z/', $value, $matches)) {
        return (string) $value;
    }

    return traduire('month.' . $matches[2]) . ' ' . $matches[1];
}

function status_label($value)
{
    $labels = [
        'CLIENT' => 'role.CLIENT',
        'APPARTEMENT' => 'status.APPARTEMENT',
        'MAISON' => 'status.MAISON',
        'STUDIO' => 'status.STUDIO',
        'VILLA' => 'status.VILLA',
        'BUREAU' => 'status.BUREAU',
        'MOBILE_MONEY' => 'status.MOBILE_MONEY',
        'VIREMENT' => 'status.VIREMENT',
        'ESPECES' => 'status.ESPECES',
        'CHEQUE' => 'status.CHEQUE',
        'AGENT' => 'role.AGENT',
        'ADMIN' => 'role.ADMIN',
        'DISPONIBLE' => 'status.DISPONIBLE',
        'LOUE' => 'status.LOUE',
        'MAINTENANCE' => 'status.MAINTENANCE',
        'EN_ATTENTE' => 'status.EN_ATTENTE',
        'CONFIRMEE' => 'status.CONFIRMEE',
        'EFFECTUEE' => 'status.EFFECTUEE',
        'ANNULEE' => 'status.ANNULEE',
        'ACTIF' => 'status.ACTIF',
        'TERMINE' => 'status.TERMINE',
        'RESILIE' => 'status.RESILIE',
        'PAYE' => 'status.PAYE',
        'EN_RETARD' => 'status.EN_RETARD',
        'OUVERT' => 'status.OUVERT',
        'EN_COURS' => 'status.EN_COURS',
        'RESOLU' => 'status.RESOLU',
        'BASSE' => 'status.BASSE',
        'NORMALE' => 'status.NORMALE',
        'URGENTE' => 'status.URGENTE',
        'CONNEXION_ECHOUEE' => 'action.CONNEXION_ECHOUEE',
        'ARCHIVAGE_BIEN' => 'action.ARCHIVAGE_BIEN',
        'SUPPRESSION_BIEN' => 'action.SUPPRESSION_BIEN',
        'DESACTIVATION_UTILISATEUR' => 'action.DESACTIVATION_UTILISATEUR',
        'CHANGEMENT_ROLE' => 'action.CHANGEMENT_ROLE',
    ];
    return isset($labels[$value])
        ? traduire($labels[$value])
        : ucfirst(strtolower(str_replace('_', ' ', $value)));
}

function photo_url($path)
{
    if (!is_string($path) || !preg_match('/\Auploads\/(?:biens|demo)\/[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $path)) {
        return base_url('/assets/images/property.svg');
    }
    if (!is_file(__DIR__ . '/../../public/' . $path)) {
        return base_url('/assets/images/property.svg');
    }
    return base_url('/' . $path);
}

function valid_date($value, $format = 'Y-m-d')
{
    $date = DateTime::createFromFormat('!' . $format, $value);
    return $date && $date->format($format) === $value;
}

function valid_amount($value, $allowZero = false)
{
    return is_numeric($value) && is_finite((float) $value) && ($allowZero ? (float) $value >= 0 : (float) $value > 0);
}

function send_email($email, $subject, $html, $text)
{
    try {
        Flight::mail()->compose()
            ->to($email)
            ->subject($subject)
            ->html($html)
            ->text($text)
            ->send();
        return true;
    } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $error) {
        error_log(sprintf('Email delivery failed (%s): %s', get_class($error), $error->getMessage()));
        return false;
    }
}
