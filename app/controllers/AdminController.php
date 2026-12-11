<?php

namespace app\controllers;
use App\Model\Bien;
use App\Model\BienPhoto;
use App\Model\Visite;
use App\Model\Contrat;
use App\Model\PaiementLoyer;
use App\Model\Incident;
use App\Model\User;
use App\Model\AuditLog;
use App\Model\Corbeille;
use Flight;
use PDOException;
use App\Model\TypeBien;

class AdminController
{
    public function journal()
    {
        $log = new AuditLog(Flight::db());
        $action = query_input('action');
        $userId = query_input('user_id');
        $date = query_input('date');

        if ($date !== '' && !valid_date($date)) {
            stop_request(422, 'Date invalide.');
        }

        $result = $log->getLogs($action, $userId, $date, query_input('page'));

        page('admin/journal', [
            'title' => 'Journal des actions',
            'logs' => $result['logs'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'pageNumber' => $result['pageNumber'],
            'actions' => $log->getActions(),
            'users' => $log->getUsers(),
            'actionFilter' => $action,
            'userFilter' => $userId,
            'dateFilter' => $date,
        ]);
    }
    public function corbeille()
    {
        $db = Flight::db();
        $biens = (new Bien($db))->getDeletedBiens();
        $users = (new User($db))->getDeletedUsers();

        page('admin/corbeille', [
            'title' => 'Corbeille',
            'biens' => $biens,
            'users' => $users,
        ]);
    }

    public function restore($type, $id)
    {
        try {
            (new Corbeille(Flight::db()))->restore($type, $id, $_SESSION['user_id']);
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        }
        flash('L’élément a été restauré. Les données liées sont inchangées.');
        redirect_to('/admin/corbeille');
    }

    public function forceDelete($type, $id)
    {
        try {
            (new Corbeille(Flight::db()))->forceDelete($type, $id, $_SESSION['user_id']);
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        } catch (PDOException $error) {
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            stop_request(409, 'Cet élément est encore lié à des données conservées.');
        }
        flash('L’élément a été supprimé définitivement.');
        redirect_to('/admin/corbeille');
    }


    public function changeRole($id)
    {
        if ((int) $id === (int) $_SESSION['user_id']) {
            stop_request(409, 'Vous ne pouvez pas modifier votre propre rôle.');
        }
        $user = (new User(Flight::db()))->getById($id);
        if (!$user->id) {
            stop_request(404, 'Utilisateur introuvable.');
        }
        try {
            $user->changeRole(input('role'), $_SESSION['user_id']);
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        }
        flash('Le rôle a été mis à jour et le changement enregistré dans le journal.');
        redirect_to('/admin/users');
    }
    public function dashboard($section = 'overview')
    {
        $titles = ['overview' => 'Tableau de bord', 'biens' => 'Mes biens', 'visites' => 'Mes visites', 'contrats' => 'Contrats de location', 'loyers' => 'Suivi des loyers', 'incidents' => 'Incidents et interventions'];
        $db = Flight::db();
        $userId = $_SESSION['user_id'];
        $paiement = new PaiementLoyer($db);
        $paiement->refreshRetards();
        page('admin/dashboard', [
            'title' => $titles[$section],
            'sectionTitle' => $titles[$section],
            'section' => $section,
            'repartition' => (new Bien($db))->getChartAdmin(),
            'biens' => (new Bien($db))->getBiensAdmin(),
            'visites' => (new Visite($db))->findAll(),
            'contrats' => (new Contrat($db))->findAll(),
            'incidents' => (new Incident($db))->findAll(),
            'loyers' => $paiement->findAll(),
            'pending' => (new Visite($db))->getPendingAgent($userId),
            'open' => (new Incident($db))->getOpenAgent($userId),
            'totalRetard' => (new PaiementLoyer($db))->getTotalRetard(),
            'totalVisiteJour' => count((new Visite(($db)))->getVisitesJour(date('Y-m-d H:i:s'))),
        ]);
    }
    public function deleteBien($id)
    {
        if (($_SESSION['role'] ?? '') !== 'ADMIN') {
            stop_request(403, 'Accès non autorisé.');
        }
        $bien = (new Bien(Flight::db()))->getById($id);
        if (!$bien->id) {
            stop_request(404, 'Bien introuvable.');
        }
        try {
            $bien->supprimerDefinitivement($_SESSION['user_id']);
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        }
        flash('Le bien a été supprimé définitivement.');
        redirect_to('/admin/biens');
    }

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

        $user->deactivate($_SESSION['user_id']);
        flash('L’utilisateur a été désactivé.');
        redirect_to('/admin/users');
    }
}

