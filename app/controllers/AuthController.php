<?php

namespace app\controllers;

use App\Model\User;
use Flight;
use PDOException;

class AuthController
{
    public function registerForm()
    {
        if (!empty($_SESSION['user_id'])) {
            redirect_to(dashboard_path());
        }
        page('register', ['title' => 'Créer un compte', 'error' => '']);
    }

    public function register()
    {
        $nom = input('nom');
        $prenom = input('prenom');
        $email = strtolower(input('email'));
        $password = $_POST['mot_de_passe'] ?? '';
        $error = $this->validateRegistration($nom, $prenom, $email, $password);

        if ($error !== '') {
            page('register', ['title' => 'Créer un compte', 'error' => $error], 422);
            return;
        }

        $user = new User(Flight::db());
        try {
            $user->register($nom, $prenom, $email, input('telephone'), $password);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            page('register', ['title' => 'Créer un compte', 'error' => 'Cette adresse email est déjà utilisée.'], 422);
            return;
        }
        flash('Votre compte est créé. Vous pouvez vous connecter.');
        redirect_to('/login');
    }

    public function loginForm()
    {
        if (!empty($_SESSION['user_id'])) {
            redirect_to(dashboard_path());
        }
        page('login', ['title' => 'Connexion', 'error' => '']);
    }

    public function login()
    {
        $email = strtolower(input('email'));
        $password = $_POST['mot_de_passe'] ?? '';
        $user = (new User(Flight::db()))->login($email, $password);

        if (!$user) {
            page('login', ['title' => 'Connexion', 'error' => 'Email ou mot de passe incorrect.'], 422);
            return;
        }

        session_regenerate_id(true);
        $_SESSION = [
            'user_id' => $user->id,
            'role' => $user->role,
            'prenom' => $user->prenom,
        ];
        redirect_to(dashboard_path());
    }

    public function logout()
    {
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $cookie['path'],
            'secure' => $cookie['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_destroy();
        redirect_to('/login');
    }
    private function validateRegistration($nom, $prenom, $email, $password)
    {
        $error = '';

        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Renseignez votre nom, votre prénom et une adresse email valide.';
        } elseif (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
            $error = 'Le mot de passe doit contenir entre 8 et 72 caractères.';
        } else {
            $existing = (new User(Flight::db()))->getByEmail($email);
            if ($existing->id) {
                $error = 'Cette adresse email est déjà utilisée.';
            }
        }

        return $error;
    }
}
