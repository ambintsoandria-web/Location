<?php

function base_url($path = '')
{
    $base = Flight::get('flight.base_url');
    return rtrim($base ?: Flight::request()->base, '/') . '/' . ltrim($path, '/');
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
    page('error', ['title' => 'Action impossible', 'message' => $message], $status);
    Flight::response()->send();
    exit;
}

function flash($message)
{
    $_SESSION['flash'] = $message;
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
    return $value ? date($withTime ? 'd/m/Y à H:i' : 'd/m/Y', strtotime($value)) : '—';
}

function status_label($value)
{
    $labels = [
        'DISPONIBLE' => 'Disponible',
        'LOUE' => 'Loué',
        'MAINTENANCE' => 'Maintenance',
        'EN_ATTENTE' => 'En attente',
        'CONFIRMEE' => 'Confirmée',
        'EFFECTUEE' => 'Effectuée',
        'ANNULEE' => 'Annulée',
        'ACTIF' => 'Actif',
        'TERMINE' => 'Terminé',
        'RESILIE' => 'Résilié',
        'PAYE' => 'Payé',
        'EN_RETARD' => 'En retard',
        'OUVERT' => 'Ouvert',
        'EN_COURS' => 'En cours',
        'RESOLU' => 'Résolu',
        'BASSE' => 'Basse',
        'NORMALE' => 'Normale',
        'URGENTE' => 'Urgente',
    ];
    return $labels[$value] ?? ucfirst(strtolower(str_replace('_', ' ', $value)));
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

function send_email($email, $content)
{
    echo "SENT TO: " . $email;
    echo "<br>";
    echo $content;
}
