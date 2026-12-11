<?php

namespace app\controllers;
use App\Model\User;
use Flight;

class AdminController
{
    public function listUsers()
    {
        $model = new User(Flight::db());
        $recherche = query_input('q');
        $role = query_input('role');
        $etat = query_input('etat');
        $tri = query_input('tri');
        $total = $model->getNombreUtilisateurs($recherche, $role, $etat);
        $pages = max(1, (int) ceil($total / 10));
        $pageNumber = min($pages, max(1, (int) query_input('page')));
        page('admin/users', [
            'title' => 'Les utilisateurs',
            'users' => $model->getListeUtilisateurs($recherche, $role, $etat, $tri, $pageNumber),
            'recherche' => $recherche,
            'roleFilter' => $role,
            'etat' => $etat,
            'tri' => $tri,
            'total' => $total,
            'pages' => $pages,
            'pageNumber' => $pageNumber,
        ]);
    }

    public function userForm()
    {
        page('admin/user-form', ['title' => 'Ajouter un utilisateur', 'error' => '']);
    }

    public function createUser()
    {
        $nom = input('nom');
        $prenom = input('prenom');
        $email = strtolower(input('email'));
        $password = $_POST['mot_de_passe'] ?? '';
        $role = input('role');
        $error = $this->validateUser($nom, $prenom, $email, $password, $role);

        if ($error !== '') {
            page('admin/user-form', ['title' => 'Ajouter un utilisateur', 'error' => $error], 422);
            return;
        }

        try {
            (new User(Flight::db()))->createUser(
                $nom,
                $prenom,
                $email,
                input('telephone'),
                $password,
                $role
            );
        } catch (PDOException $error) {
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            page('admin/user-form', [
                'title' => 'Ajouter un utilisateur',
                'error' => 'Cette adresse email est déjà utilisée.',
            ], 422);
            return;
        }

        flash('L’utilisateur a été créé.');
        redirect_to('/admin/users');
    }

    private function validateUser($nom, $prenom, $email, $password, $role)
    {
        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Renseignez le nom, le prénom et une adresse email valide.';
        }
        if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
            return 'Le mot de passe doit contenir entre 8 et 72 caractères.';
        }
        if (!in_array($role, ['CLIENT', 'AGENT', 'ADMIN'], true)) {
            return 'Choisissez un rôle valide.';
        }
        if ((new User(Flight::db()))->getByEmail($email)->id) {
            return 'Cette adresse email est déjà utilisée.';
        }

        return '';
    }

    public function enableUser($id)
    {
        $user = (new User(Flight::db()))->getById($id);
        if (!$user->id) {
            stop_request(404, 'Utilisateur introuvable.');
        }
        if ($user->deleted_at === null) {
            stop_request(409, 'Cet utilisateur est déjà actif.');
        }

        $user->activate();
        flash('L’utilisateur a été réactivé.');
        redirect_to('/admin/users');
    }

    public function disableUser($id)
    {
        if ((int) $id === (int) $_SESSION['user_id']) {
            stop_request(409, 'Vous ne pouvez pas désactiver votre propre compte.');
        }
        $user = (new User(Flight::db()))->getById($id);
        if (!$user->id) {
            stop_request(404, 'Utilisateur introuvable.');
        }
        if ($user->deleted_at !== null) {
            stop_request(409, 'Cet utilisateur est déjà désactivé.');
        }

        $user->deactivate();
        flash('L’utilisateur a été désactivé.');
        redirect_to('/admin/users');
    }
}

