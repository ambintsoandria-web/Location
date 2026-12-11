<?php

namespace app\controllers;

use App\Model\Bien;
use App\Model\BienPhoto;
use Flight;

class BienController
{
    public function index()
    {
        $quartier = query_input('quartier');
        $type = query_input('type_bien');
        $maximum = query_input('loyer_max');
        $model = new Bien(Flight::db());
        $recherche = query_input('q');
        $tri = query_input('tri') ?: 'recent';
        $total = $model->getNombreCatalogue($quartier, $type, $maximum, $recherche);
        $pages = max(1, (int) ceil($total / 6));
        $pageNumber = min($pages, max(1, (int) query_input('page')));
        $results = $model->getCatalogue($quartier, $type, $maximum, $recherche, $tri, $pageNumber);
        $quartiers = $model->getQuartiers();
        $types = (new \App\Model\TypeBien(Flight::db()))->getAll();
        page('biens/index', [
            'title' => 'Trouvez votre prochain chez-vous',
            'results' => $results,
            'recherche' => $recherche,
            'tri' => $tri,
            'total' => $total,
            'pages' => $pages,
            'pageNumber' => $pageNumber,
            'types' => $types,
            'quartiers' => $quartiers,
            'quartier' => $quartier,
            'type' => $type,
            'maximum' => $maximum,
        ]);
    }

    public function show($id)
    {
        $bien = (new Bien(Flight::db()))->getDisponible($id);
        $role = $_SESSION['role'] ?? '';
        $canManage = !empty($_SESSION['user_id']) && in_array($role, ['AGENT', 'ADMIN'], true);
        if (!$bien->id && $canManage) {
            $bien = (new Bien(Flight::db()))->getBienAgent($_SESSION['user_id'], $id);
        }
        if (!$bien->id) {
            stop_request(404, 'Ce bien est introuvable ou ne peut plus être réservé.');
        }
        $photos = (new BienPhoto(Flight::db()))->getByBienIdList($bien->id);
        $isOwner = $canManage && (int) $bien->agent_id === (int) $_SESSION['user_id'];
        $isAdmin = $_SESSION['role'] === 'ADMIN';
        page('biens/show', [
            'title' => $bien->titre,
            'bien' => $bien,
            'photos' => $photos,
            'isOwner' => $isOwner,
            'isAdmin' => $isAdmin,
        ]);
    }
}
