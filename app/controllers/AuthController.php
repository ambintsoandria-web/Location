<?php

namespace app\controllers;

use App\Model\AuditLog;
use App\Model\AuthToken;
use App\Model\User;
use App\Model\UserPreference;
use app\utils\LocalMailbox;
use flight\ActiveRecord;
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
        $this->sendVerification($user);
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
        $db = Flight::db();
        $email = strtolower(input('email'));
        $password = $_POST['mot_de_passe'] ?? '';
        $user = (new User(Flight::db()))->login($email, $password);

        if (!$user) {
            page('login', ['title' => 'Connexion', 'error' => 'Email ou mot de passe incorrect.'], 422);
            (new AuditLog($db))->failedLogin($email);
            return;
        }
        if ($user->deleted_at !== null) {
            (new AuditLog($db))->failedLogin($email);
            page('login', ['title' => 'Connexion', 'error' => 'Il n’est pas possible de se connecter à ce compte.'], 422);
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

    public function profile()
    {
        $profile = (new User(Flight::db()))->getPublicProfile($_SESSION['user_id']);
        if (!$profile) {
            stop_request(404, 'Profil introuvable.');
        }
        page('profile', ['title' => 'Mon profil', 'profile' => $profile, 'isOwner' => true]);
    }

    public function publicProfile($id)
    {
        $profile = (new User(Flight::db()))->getPublicProfile($id);
        if (!$profile) {
            stop_request(404, 'Profil introuvable.');
        }
        page('profile', [
            'title' => 'Profil de ' . $profile->prenom . ' ' . $profile->nom,
            'profile' => $profile,
            'isOwner' => !empty($_SESSION['user_id']) && (int) $_SESSION['user_id'] === (int) $profile->id,
        ]);
    }

    public function profileForm()
    {
        $user = $this->authenticatedUser();
        page('profile-edit', [
            'title' => 'Modifier mon profil',
            'error' => '',
            'preferencesError' => '',
            'user' => $user,
            'preferences' => $this->preferencesForUser($user->id),
        ]);
    }

    public function updatePreferences()
    {
        $user = $this->authenticatedUser();
        $langue = input('langue');
        $notification = input('notification');
        $preferences = $this->preferencesForUser($user->id);

        if (!in_array($langue, ['fr', 'mg', 'en'], true) || !in_array($notification, ['0', '1'], true)) {
            page('profile-edit', [
                'title' => 'Modifier mon profil',
                'error' => '',
                'preferencesError' => 'Choisissez une langue et une préférence de notification valides.',
                'user' => $user,
                'preferences' => $preferences,
            ], 422);
            return;
        }

        (new UserPreference(Flight::db()))->savePreferences(
            $user->id,
            $langue,
            $notification === '1'
        );

        flash('Vos préférences ont été mises à jour.');
        redirect_to('/profil/modifier');
    }

    public function updateProfile()
    {
        $user = $this->authenticatedUser();
        $preferences = $this->preferencesForUser($user->id);
        $nom = input('nom');
        $prenom = input('prenom');
        $email = strtolower(input('email'));
        $telephone = input('telephone');
        $oldPassword = $_POST['ancien_mot_de_passe'] ?? '';
        $newPassword = $_POST['nouveau_mot_de_passe'] ?? '';
        $error = '';

        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Renseignez le nom, le prénom et une adresse email valide.';
        } elseif (!is_string($oldPassword) || !is_string($newPassword)) {
            $error = 'Les mots de passe renseignés sont invalides.';
        } elseif ($oldPassword !== '' || $newPassword !== '') {
            if ($oldPassword === '' || $newPassword === '') {
                $error = 'Renseignez l’ancien et le nouveau mot de passe pour le modifier.';
            } elseif (!password_verify($oldPassword, $user->mot_de_passe)) {
                $error = 'L’ancien mot de passe est incorrect.';
            } elseif (strlen($newPassword) < 8 || strlen($newPassword) > 72 || strpos($newPassword, "\0") !== false) {
                $error = 'Le nouveau mot de passe doit contenir entre 8 et 72 caractères.';
            }
        }

        $existing = $error === '' ? (new User(Flight::db()))->getByEmail($email) : null;
        if ($existing && $existing->id && (int) $existing->id !== (int) $user->id) {
            $error = 'Cette adresse email est déjà utilisée.';
        }

        if ($error !== '') {
            page('profile-edit', [
                'title' => 'Modifier mon profil',
                'error' => $error,
                'preferencesError' => '',
                'user' => $user,
                'preferences' => $preferences,
            ], 422);
            return;
        }

        $previousEmail = $user->pending_email ?: $user->email;
        try {
            $user->updateProfile($nom, $prenom, $email, $telephone, $newPassword !== '' ? $newPassword : null);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            page('profile-edit', [
                'title' => 'Modifier mon profil',
                'error' => 'Cette adresse email est déjà utilisée.',
                'preferencesError' => '',
                'user' => $user,
                'preferences' => $preferences,
            ], 422);
            return;
        }

        if (($user->pending_email ?: $user->email) !== $previousEmail) {
            $this->sendVerification($user);
        }
        $_SESSION['prenom'] = $user->prenom;
        flash('Votre profil a été mis à jour.');
        redirect_to('/profil');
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

    private function authenticatedUser()
    {
        $user = (new User(Flight::db()))->getUtilisateurActif($_SESSION['user_id']);
        if (!$user->id) {
            stop_request(404, 'Utilisateur introuvable.');
        }
        return $user;
    }

    private function preferencesForUser($userId)
    {
        $preferences = (new UserPreference(Flight::db()))->getByUserId($userId);
        if (!$preferences || !$preferences->id) {
            return (object) ['langue' => 'fr', 'notification' => 1];
        }
        return $preferences;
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

    private function sendVerification($user)
    {
        $token = (new AuthToken(Flight::db()))->createVerification($user);
        $link = base_url('/verify-email?token=' . $token);
        (new LocalMailbox())->save($user, $link);
    }

    public function verificationMailbox()
    {
        $user = $this->authenticatedUser();
        $mail = (new LocalMailbox())->read($user->id);
        page('verification-email', ['title' => 'Vérification email', 'user' => $user, 'mail' => $mail]);
    }

    public function verifyEmail()
    {
        try {
            $user = (new AuthToken(Flight::db()))->verifyEmail(query_input('token'));
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        } catch (PDOException $error) {
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            stop_request(409, 'Cette adresse email est déjà utilisée.');
        }
        flash('Votre adresse email est maintenant vérifiée.');
        redirect_to(!empty($_SESSION['user_id']) ? '/profil' : '/login');
    }

    public function resendVerification()
    {
        $user = $this->authenticatedUser();
        if (!$user->email_verifie || $user->pending_email) {
            $this->sendVerification($user);
            flash('Un nouveau lien est disponible dans votre boîte locale.');
        }
        redirect_to('/verification-email');
    }

    public function requestEmailChange()
    {
        $user = $this->authenticatedUser();
        $email = strtolower(input('nouvel_email'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            stop_request(422, 'Adresse email invalide.');
        }
        $existing = (new User(Flight::db()))->getByEmail($email);
        if ($existing->id && (int) $existing->id !== (int) $user->id) {
            stop_request(422, 'Cette adresse email est déjà utilisée.');
        }
        $user->requestEmailChange($email);
        $this->sendVerification($user);
        redirect_to('/verification-email');
    }

    public function reinitPasswordForm()
    {
        page('reinit-password', ['title' => 'Réinitialisation de mot de passe']);
    }

    public function reinitPassword()
    {
        $email = strtolower(input('email'));
        if ((new AuthToken(Flight::db()))->isThereTokenRecent($email)) {
            page('reinit-password', ['title' => 'Réinitialisation de mot de passe', 'error' => 'Vous avez déjà demandé un lien récemment, patientez une minute.']);
            return;
        }
        $token = (new AuthToken(Flight::db()))->creerTokenPourReinitMotDePasse($email);
        send_email($email, "http://localhost:8000/reinit-password-link?token=$token");
        page('reinit-password', ['title' => 'Réinitialisation de mot de passe', 'success' => 'Lien envoyé, consultez votre boîte email.', 'envoye' => true]);
    }

    public function reinitPasswordLinkForm()
    {
        $token = query_input('token');
        try {
            $auth_token = (new AuthToken(Flight::db()))->utiliserToken($token);
            page('reinit-password-link', ['title' => 'Réinitialisation de mot de passe', 'user_id' => $auth_token->user_id]);
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        }
    }

    public function reinitPasswordLink()
    {
        $user_id = input('user_id');
        $password = input('mot_de_passe');

        $user = (new User(Flight::db()))->find($user_id);
        $user->changePassword($password);
        flash('Votre mot de passe a été réinitialisé.');
        redirect_to('/login');
    }
}
