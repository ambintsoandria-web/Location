<?php

namespace app\middlewares;

use Flight;

class RequestOnceMiddleware
{
    public function before(array $params): void
    {
        $token = $_SERVER['HTTP_X_REQUEST_TOKEN'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $token === '') {
            return;
        }
        if (!preg_match('/^[a-f0-9]{32}$/', $token) || !hash_equals(csrf_token(), input('csrf'))) {
            stop_request(403, 'Formulaire invalide. Rechargez la page.');
        }
        $key = hash('sha256', $_SERVER['REQUEST_URI'] . $token);
        if (isset($_SESSION['requests'][$key])) {
            $path = $_SESSION['requests'][$key];
            if ($path !== '') {
                redirect_to($path);
            }
            stop_request(409, 'Cet envoi a déjà été reçu. Consultez la liste avant de recommencer.');
        }
        $_SESSION['requests'][$key] = '';
        Flight::set('request_once_key', $key);
    }
}
