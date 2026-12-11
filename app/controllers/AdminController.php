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
            stop_request(422, traduire('error.invalid_date'));
        }

        $result = $log->getLogs($action, $userId, $date, query_input('page'));

        page('admin/journal', [
            'title' => traduire('admin.journal_title'),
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
            stop_request(409, traduire('message.self_role_change'));
        }
        $user = (new User(Flight::db()))->getById($id);
        if (!$user->id) {
            stop_request(404, traduire('error.user_not_found'));
        }
        try {
            $user->changeRole(input('role'), $_SESSION['user_id']);
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        }
        flash(traduire('message.role_updated'));
        redirect_to('/admin/users');
    }
    public function dashboard($section = 'overview')
    {
        $titles = [
            'overview' => traduire('dashboard.overview'),
            'biens' => traduire('properties.all'),
            'visites' => traduire('visits.all'),
            'contrats' => traduire('contracts.all'),
            'loyers' => traduire('rents.all'),
            'incidents' => traduire('issues.title'),
        ];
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
            stop_request(403, traduire('error.unauthorized'));
        }
        $bien = (new Bien(Flight::db()))->getById($id);
        if (!$bien->id) {
            stop_request(404, traduire('error.property_not_found'));
        }
        try {
            $bien->supprimerDefinitivement($_SESSION['user_id']);
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        }
        flash(traduire('message.property_deleted'));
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
            'title' => traduire('admin.users_title'),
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
        page('admin/user-form', ['title' => traduire('admin.add_user'), 'error' => '']);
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
            page('admin/user-form', ['title' => traduire('admin.add_user'), 'error' => $error], 422);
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
                'title' => traduire('admin.add_user'),
                'error' => traduire('profile.email_taken'),
            ], 422);
            return;
        }

        flash(traduire('message.user_created'));
        redirect_to('/admin/users');
    }

    private function validateUser($nom, $prenom, $email, $password, $role)
    {
        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return traduire('auth.register.invalid_details');
        }
        if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
            return traduire('auth.register.invalid_password');
        }
        if (!in_array($role, ['CLIENT', 'AGENT', 'ADMIN'], true)) {
            return traduire('error.invalid_role');
        }
        if ((new User(Flight::db()))->getByEmail($email)->id) {
            return traduire('profile.email_taken');
        }

        return '';
    }

    public function enableUser($id)
    {
        $user = (new User(Flight::db()))->getById($id);
        if (!$user->id) {
            stop_request(404, traduire('error.user_not_found'));
        }
        if ($user->deleted_at === null) {
            stop_request(409, traduire('message.user_already_active'));
        }

        $user->activate();
        flash(traduire('message.user_reactivated'));
        redirect_to('/admin/users');
    }

    public function disableUser($id)
    {
        if ((int) $id === (int) $_SESSION['user_id']) {
            stop_request(409, traduire('error.self_deactivate'));
        }
        $user = (new User(Flight::db()))->getById($id);
        if (!$user->id) {
            stop_request(404, traduire('error.user_not_found'));
        }
        if ($user->deleted_at !== null) {
            stop_request(409, traduire('message.user_already_inactive'));
        }

        $user->deactivate($_SESSION['user_id']);
        flash(traduire('message.user_deactivated'));
        redirect_to('/admin/users');
    }
}

