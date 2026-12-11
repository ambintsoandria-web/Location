<?php

namespace app\controllers;

use App\Model\AuditLog;
use App\Model\AuthToken;
use App\Model\User;
use App\Model\UserPreference;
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
        page('register', ['title' => traduire('auth.register.title'), 'error' => '']);
    }

    public function register()
    {
        $nom = input('nom');
        $prenom = input('prenom');
        $email = strtolower(input('email'));
        $password = $_POST['mot_de_passe'] ?? '';
        $error = $this->validateRegistration($nom, $prenom, $email, $password);

        if ($error !== '') {
            page('register', ['title' => traduire('auth.register.title'), 'error' => $error], 422);
            return;
        }

        $user = new User(Flight::db());
        try {
            $user->register($nom, $prenom, $email, input('telephone'), $password);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            page('register', ['title' => traduire('auth.register.title'), 'error' => traduire('profile.email_taken')], 422);
            return;
        }
        if ($this->sendVerification($user)) {
            flash(traduire('auth.register.created'));
        } else {
            flash(traduire('error.mail_delivery_failed'), 'error');
        }
        redirect_to('/login');
    }

    public function loginForm()
    {
        if (!empty($_SESSION['user_id'])) {
            redirect_to(dashboard_path());
        }
        page('login', ['title' => traduire('auth.login.title'), 'error' => '']);
    }

    public function login()
    {
        $db = Flight::db();
        $email = strtolower(input('email'));
        $password = $_POST['mot_de_passe'] ?? '';
        $user = (new User(Flight::db()))->login($email, $password);

        if (!$user) {
            page('login', ['title' => traduire('auth.login.title'), 'error' => traduire('auth.login.invalid_credentials')], 422);
            (new AuditLog($db))->failedLogin($email);
            return;
        }
        if ($user->deleted_at !== null) {
            (new AuditLog($db))->failedLogin($email);
            page('login', ['title' => traduire('auth.login.title'), 'error' => traduire('auth.login.account_unavailable')], 422);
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
            stop_request(404, traduire('error.profile_not_found'));
        }
        page('profile', [        'title' => traduire('profile.title'), 'profile' => $profile, 'isOwner' => true]);
    }

    public function publicProfile($id)
    {
        $profile = (new User(Flight::db()))->getPublicProfile($id);
        if (!$profile) {
            stop_request(404, traduire('error.profile_not_found'));
        }
        page('profile', [
            'title' => traduire('profile.public_title', ['name' => $profile->prenom . ' ' . $profile->nom]),
            'profile' => $profile,
            'isOwner' => !empty($_SESSION['user_id']) && (int) $_SESSION['user_id'] === (int) $profile->id,
        ]);
    }

    public function profileForm()
    {
        $user = $this->authenticatedUser();
        page('profile-edit', [
            'title' => traduire('profile.edit_title'),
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
                'title' => traduire('profile.edit_title'),
                'error' => '',
                'preferencesError' => traduire('profile.preferences_error'),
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

        flash(traduire('profile.preferences_updated'));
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
            $error = traduire('profile.invalid_details');
        } elseif (!is_string($oldPassword) || !is_string($newPassword)) {
            $error = traduire('profile.invalid_passwords');
        } elseif ($oldPassword !== '' || $newPassword !== '') {
            if ($oldPassword === '' || $newPassword === '') {
                $error = traduire('profile.password_fields_required');
            } elseif (!password_verify($oldPassword, $user->mot_de_passe)) {
                $error = traduire('profile.old_password_wrong');
            } elseif (strlen($newPassword) < 8 || strlen($newPassword) > 72 || strpos($newPassword, "\0") !== false) {
                $error = traduire('profile.new_password_invalid');
            }
        }

        $existing = $error === '' ? (new User(Flight::db()))->getByEmail($email) : null;
        if ($existing && $existing->id && (int) $existing->id !== (int) $user->id) {
            $error = traduire('profile.email_taken');
        }

        if ($error !== '') {
            page('profile-edit', [
                'title' => traduire('profile.edit_title'),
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
                'title' => traduire('profile.edit_title'),
                'error' => traduire('profile.email_taken'),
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
        flash(traduire('profile.profile_updated'));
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
            stop_request(404, traduire('error.user_not_found'));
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
            $error = traduire('auth.register.invalid_details');
        } elseif (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
            $error = traduire('auth.register.invalid_password');
        } else {
            $existing = (new User(Flight::db()))->getByEmail($email);
            if ($existing->id) {
                $error = traduire('profile.email_taken');
            }
        }
        return $error;
    }

    private function sendVerification($user): bool
    {
        $token = (new AuthToken(Flight::db()))->createVerification($user);
        $linkPath = '/verify-email?token=' . rawurlencode($token);
        $link = absolute_url($linkPath);
        $email = $user->pending_email ?: $user->email;
        $instructions = traduire('verification.instructions');
        $action = traduire('verification.action');
        $html = '<p>' . e($instructions) . '</p><p><a href="' . e($link) . '">' . e($action) . '</a></p>';
        $text = $instructions . "\n\n" . $action . ': ' . $link;
        return send_email($email, traduire('verification.email_subject'), $html, $text);
    }

    public function verificationMailbox()
    {
        $user = $this->authenticatedUser();
        page('verification-email', ['title' => traduire('verification.mailbox_title'), 'user' => $user]);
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
            stop_request(409, traduire('profile.email_taken'));
        }
        flash(traduire('verification.verified_flash'));
        redirect_to(!empty($_SESSION['user_id']) ? '/profil' : '/login');
    }

    public function resendVerification()
    {
        $user = $this->authenticatedUser();
        if (!$user->email_verifie || $user->pending_email) {
            if ($this->sendVerification($user)) {
                flash(traduire('verification.new_link_flash'));
            } else {
                flash(traduire('error.mail_delivery_failed'), 'error');
            }
        }
        redirect_to('/verification-email');
    }

    public function requestEmailChange()
    {
        $user = $this->authenticatedUser();
        $email = strtolower(input('nouvel_email'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            stop_request(422, traduire('error.invalid_email'));
        }
        $existing = (new User(Flight::db()))->getByEmail($email);
        if ($existing->id && (int) $existing->id !== (int) $user->id) {
            stop_request(422, traduire('profile.email_taken'));
        }
        $user->requestEmailChange($email);
        if (!$this->sendVerification($user)) {
            flash(traduire('error.mail_delivery_failed'), 'error');
        }
        redirect_to('/verification-email');
    }

    public function reinitPasswordForm()
    {
        page('reinit-password', ['title' => traduire('auth.reset.new_password_title')]);
    }

    public function reinitPassword()
    {
        $email = strtolower(input('email'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            page('reinit-password', [
                'title' => traduire('auth.reset.new_password_title'),
                'error' => traduire('error.invalid_email'),
            ], 422);
            return;
        }
        if ((new AuthToken(Flight::db()))->isThereTokenRecent($email)) {
            page('reinit-password', ['title' => traduire('auth.reset.new_password_title'), 'error' => traduire('auth.reset.recent_request')]);
            return;
        }
        $token = (new AuthToken(Flight::db()))->creerTokenPourReinitMotDePasse($email);
        $link = absolute_url('/reinit-password-link?token=' . rawurlencode($token));
        $instructions = traduire('auth.reset.email_instructions');
        $action = traduire('auth.reset.email_action');
        $html = '<p>' . e($instructions) . '</p><p><a href="' . e($link) . '">' . e($action) . '</a></p>';
        $text = $instructions . "\n\n" . $action . ': ' . $link;
        if (!send_email($email, traduire('auth.reset.email_subject'), $html, $text)) {
            page('reinit-password', [
                'title' => traduire('auth.reset.new_password_title'),
                'error' => traduire('error.mail_delivery_failed'),
            ], 503);
            return;
        }
        page('reinit-password', ['title' => traduire('auth.reset.new_password_title'), 'success' => traduire('auth.reset.sent'), 'envoye' => true]);
    }

    public function reinitPasswordLinkForm()
    {
        $token = query_input('token');
        try {
            $auth_token = (new AuthToken(Flight::db()))->utiliserToken($token);
            page('reinit-password-link', ['title' => traduire('auth.reset.new_password_title'), 'user_id' => $auth_token->user_id]);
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
        flash(traduire('auth.reset.complete'));
        redirect_to('/login');
    }
}
