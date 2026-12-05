<?php

namespace app\middlewares;

use App\Model\User;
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
    }
}
