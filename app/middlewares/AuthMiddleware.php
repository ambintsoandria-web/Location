<?php

namespace app\middlewares;

use App\Model\User;
use App\Model\UserPreference;
use Flight;

class AuthMiddleware
{
    public function before(array $params): void
    {
        if (empty($_SESSION['user_id'])) {
            redirect_to('/login');
        }
        $user = (new User(Flight::db()))->getUtilisateurActif($_SESSION['user_id']);
        if (!$user->id || $user->role !== ($_SESSION['role'] ?? '')) {
            $_SESSION = [];
            session_regenerate_id(true);
            redirect_to('/login');
        }
        $preferences = (new UserPreference(Flight::db()))->getByUserId($user->id);
        $_SESSION['langue'] = $preferences->id && in_array($preferences->langue, ['fr', 'mg', 'en'], true)
            ? $preferences->langue
            : 'fr';
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $allowed = ['/verification-email', '/resend-verification', '/profile/change-email', '/profil', '/profil/modifier', '/profil/preferences', '/logout'];
        $allowed = array_map('base_url', $allowed);
        if (!(int) $user->email_verifie && !in_array($path, $allowed, true)) {
            redirect_to('/verification-email');
        }
    }
}
