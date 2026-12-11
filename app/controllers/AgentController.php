<?php

namespace app\controllers;

use App\Model\Bien;
use App\Model\BienPhoto;
use App\Model\Visite;
use App\Model\Contrat;
use App\Model\PaiementLoyer;
use App\Model\Incident;
use App\Model\HistoriqueStatutVisite;
use App\Model\User;
use Flight;
use App\Model\TypeBien;

class AgentController
{
    private const MAX_BIEN_PHOTOS = 10;
    private const MAX_PHOTO_BYTES = 5242880;

    public function biens()
    {
        $this->dashboard('biens');
    }

    public function visites()
    {
        $this->dashboard('visites');
    }

    public function visiteDetails($id)
    {
        $db = Flight::db();
        $visite = (new Visite($db))->getDetailsById($id);
        if (!$visite) {
            stop_request(404, 'Visite introuvable.');
        }

        $isAdmin = ($_SESSION['role'] ?? '') === 'ADMIN';
        if (!$isAdmin && (int) $visite->agent_id !== (int) $_SESSION['user_id']) {
            stop_request(403, 'Cette visite ne concerne pas un de vos biens.');
        }

        $basePath = $isAdmin ? '/admin' : '/agent';
        page('visites/detail', [
            'title' => 'Détail de la visite',
            'visite' => $visite,
            'historique' => (new HistoriqueStatutVisite($db))->getByVisiteId($id),
            'isClient' => false,
            'backUrl' => $basePath . '/visites',
        ]);
    }

    public function contrats()
    {
        $this->dashboard('contrats');
    }

    public function loyers()
    {
        $this->dashboard('loyers');
    }

    public function incidents()
    {
        $this->dashboard('incidents');
    }

    public function dashboard($section = 'overview')
    {
        $isAdmin = ($_SESSION['role'] ?? '') === 'ADMIN';
        $titles = ['overview' => 'Tableau de bord', 'biens' => 'Mes biens', 'visites' => 'Mes visites', 'contrats' => 'Contrats de location', 'loyers' => 'Suivi des loyers', 'incidents' => 'Incidents et interventions'];
        if ($isAdmin) {
            $titles = [
                'overview' => 'Vue d’ensemble',
                'biens' => 'Tous les biens',
                'visites' => 'Toutes les visites',
                'contrats' => 'Tous les contrats',
                'loyers' => 'Tous les loyers',
                'incidents' => 'Incidents et interventions',
            ];
        }
        $db = Flight::db();
        $userId = $_SESSION['user_id'];
        $paiement = new PaiementLoyer($db);
        $paiement->refreshRetards();
        $anneeCourante = (int) date('Y');
        $annee = $anneeCourante;
        $evolutionPaiements = [];
        $totalPaiements = 0.0;
        if ($section === 'overview') {
            $anneeDemandee = $_GET['annee'] ?? null;
            if ($anneeDemandee !== null && $anneeDemandee !== '') {
                if (!is_string($anneeDemandee) || !preg_match('/\A\d{4}\z/', $anneeDemandee)) {
                    stop_request(422, 'Sélectionnez une année valide.');
                }
                $annee = (int) $anneeDemandee;
                if ($annee < 2000 || $annee > $anneeCourante) {
                    stop_request(422, 'L’année doit être comprise entre 2000 et l’année en cours.');
                }
            }

            $evolutionPaiements = $isAdmin
                ? $paiement->getMonthlyPaidAmountsForAllAgents($annee)
                : $paiement->getMonthlyPaidAmountsForAgent($userId, $annee);
            $maxPaiementMensuel = 0.0;
            foreach ($evolutionPaiements as $mois) {
                $maxPaiementMensuel = max($maxPaiementMensuel, $mois->total);
                $totalPaiements += $mois->total;
            }
            $libellesMois = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
            foreach ($evolutionPaiements as $mois) {
                $date = \DateTimeImmutable::createFromFormat('!Y-m', $mois->month);
                $mois->label = $libellesMois[(int) $date->format('n') - 1];
                $mois->height = $maxPaiementMensuel > 0 && $mois->total > 0
                    ? max(2, round($mois->total / $maxPaiementMensuel * 100, 2))
                    : 0;
            }
        }
        $bien = new Bien($db);
        $visite = new Visite($db);
        $contrat = new Contrat($db);
        $incidents = new Incident($db);
        $isFilteredList = in_array($section, ['biens', 'visites', 'contrats', 'loyers'], true);
        $biens = [];
        $visites = [];
        $contrats = [];
        $loyers = [];
        $agents = [];
        $types = [];
        $filters = [
            'q' => query_input('q'),
            'statut' => query_input('statut'),
            'agent_id' => query_input('agent_id'),
            'tri' => query_input('tri') ?: 'recent',
            'type_bien' => query_input('type_bien'),
            'etat' => query_input('etat'),
            'mois' => query_input('mois'),
            'annee' => query_input('annee'),
        ];
        $total = 0;
        $pages = 1;
        $pageNumber = 1;
        $statusOptions = [];
        $sortOptions = [];
        $filterMonthOptions = [];
        $filterYearOptions = [];

        if ($isFilteredList) {
            $agents = $isAdmin ? (new User($db))->getAgentsForFilter() : [];
            $statusOptions = [
                'biens' => ['DISPONIBLE' => 'Disponibles', 'LOUE' => 'Loués', 'MAINTENANCE' => 'En maintenance'],
                'visites' => ['EN_ATTENTE' => 'En attente', 'CONFIRMEE' => 'Confirmées', 'EFFECTUEE' => 'Effectuées', 'ANNULEE' => 'Annulées'],
                'contrats' => ['ACTIF' => 'Actifs', 'TERMINE' => 'Terminés', 'RESILIE' => 'Résiliés'],
                'loyers' => ['EN_ATTENTE' => 'En attente', 'EN_RETARD' => 'En retard', 'PAYE' => 'Payés'],
            ][$section];
            $sortOptions = [
                'biens' => ['recent' => 'Plus récents', 'loyer_asc' => 'Loyer croissant', 'loyer_desc' => 'Loyer décroissant'],
                'visites' => ['recent' => 'Plus récentes', 'date_asc' => 'Date croissante', 'date_desc' => 'Date décroissante'],
                'contrats' => ['recent' => 'Plus récents', 'date_asc' => 'Date de début croissante', 'date_desc' => 'Date de début décroissante'],
                'loyers' => ['recent' => 'Plus récents', 'due_asc' => 'Échéance croissante', 'due_desc' => 'Échéance décroissante'],
            ][$section];

            if (!isset($sortOptions[$filters['tri']])) {
                $filters['tri'] = 'recent';
            }
            if (!isset($statusOptions[$filters['statut']])) {
                $filters['statut'] = '';
            }
            if (!$isAdmin || ($filters['agent_id'] !== '' && !ctype_digit($filters['agent_id']))) {
                $filters['agent_id'] = '';
            }
            $listAgentId = $isAdmin ? null : $userId;
            if ($section === 'biens') {
                $types = (new TypeBien($db))->getAll();
                $validTypes = array_map(static function ($type) {
                    return $type->code;
                }, $types);
                if (!in_array($filters['type_bien'], $validTypes, true)) {
                    $filters['type_bien'] = '';
                }
                if (!$isAdmin || !in_array($filters['etat'], ['actif', 'archive'], true)) {
                    $filters['etat'] = '';
                }
                $total = $bien->getListCount($filters, $listAgentId);
                $pages = max(1, (int) ceil($total / 10));
                $pageNumber = min($pages, max(1, (int) query_input('page')));
                $biens = $bien->getListPage($filters, $pageNumber, $listAgentId);
            } elseif ($section === 'visites') {
                $total = $visite->getListCount($filters, $listAgentId);
                $pages = max(1, (int) ceil($total / 10));
                $pageNumber = min($pages, max(1, (int) query_input('page')));
                $visites = $visite->getListPage($filters, $pageNumber, $listAgentId);
            } elseif ($section === 'contrats') {
                $total = $contrat->getListCount($filters, $listAgentId);
                $pages = max(1, (int) ceil($total / 10));
                $pageNumber = min($pages, max(1, (int) query_input('page')));
                $contrats = $contrat->getListPage($filters, $pageNumber, $listAgentId);
            } else {
                $filterMonthOptions = [
                    ['value' => '01', 'label' => 'Janvier'],
                    ['value' => '02', 'label' => 'Février'],
                    ['value' => '03', 'label' => 'Mars'],
                    ['value' => '04', 'label' => 'Avril'],
                    ['value' => '05', 'label' => 'Mai'],
                    ['value' => '06', 'label' => 'Juin'],
                    ['value' => '07', 'label' => 'Juillet'],
                    ['value' => '08', 'label' => 'Août'],
                    ['value' => '09', 'label' => 'Septembre'],
                    ['value' => '10', 'label' => 'Octobre'],
                    ['value' => '11', 'label' => 'Novembre'],
                    ['value' => '12', 'label' => 'Décembre'],
                ];
                foreach ($paiement->getAvailableMonths($listAgentId) as $availableMonth) {
                    if (is_string($availableMonth) && preg_match('/\A(\d{4})-(0[1-9]|1[0-2])\z/', $availableMonth, $matches)) {
                        $filterYearOptions[$matches[1]] = $matches[1];
                    }
                }
                $filterYearOptions = array_values($filterYearOptions);
                $validMonths = array_column($filterMonthOptions, 'value');
                if (!in_array($filters['mois'], $validMonths, true)) {
                    $filters['mois'] = '';
                }
                if (!in_array($filters['annee'], $filterYearOptions, true)) {
                    $filters['annee'] = '';
                }
                $total = $paiement->getListCount($filters, $listAgentId);
                $pages = max(1, (int) ceil($total / 10));
                $pageNumber = min($pages, max(1, (int) query_input('page')));
                $loyers = $paiement->getListPage($filters, $pageNumber, $listAgentId);
            }
        } else {
            $biens = $isAdmin ? $bien->getAllForAdmin() : $bien->getBiensAgent($userId);
            $visites = $isAdmin ? $visite->getAllForAdmin() : $visite->getByAgent($userId);
            $contrats = $isAdmin ? $contrat->getAllForAdmin() : $contrat->getByAgent($userId);
            $loyers = $isAdmin ? $paiement->getAllForAdmin() : $paiement->getByAgent($userId);
        }

        page('common-admin-agent/dashboard', [
            'title' => $titles[$section],
            'sectionTitle' => $titles[$section],
            'section' => $section,
            'isAdmin' => $isAdmin,
            'repartition' => $section === 'overview'
                ? ($isAdmin ? $bien->getRepartitionForAdmin() : $bien->getRepartitionAgent($userId))
                : [],
            'biens' => $biens,
            'visites' => $visites,
            'contrats' => $contrats,
            'incidents' => $incidents->getByAgent($userId),
            'loyers' => $loyers,
            'pending' => $isAdmin ? $visite->getPendingForAdmin() : $visite->getPendingAgent($userId),
            'open' => $incidents->getOpenAgent($userId),
            'totalRetard' => $isAdmin ? $paiement->getTotalRetardForAdmin() : $paiement->getTotalRetardAgent($userId),
            'filters' => $filters,
            'filterAgents' => $agents,
            'filterTypes' => $types,
            'total' => $total,
            'pages' => $pages,
            'pageNumber' => $pageNumber,
            'statusOptions' => $statusOptions,
            'sortOptions' => $sortOptions,
            'filterMonthOptions' => $filterMonthOptions,
            'filterYearOptions' => $filterYearOptions,
            'evolutionPaiements' => $evolutionPaiements,
            'totalPaiements' => $totalPaiements,
            'totalVisiteJour' => count((new Visite(($db)))->getVisitesJour(date('Y-m-d H:i:s'))),
            'annee' => $annee,
            'anneeCourante' => $anneeCourante,
        ]);
    }

    public function bienForm()
    {
        $this->renderBienForm(null, [], '', false);
    }

    public function deleteForm($id)
    {
        $bien = $this->bienForAgent($id);
        page('agent/delete', ['title' => 'Archiver un bien', 'bien' => $bien]);
    }

    public function deleteBien($id)
    {
        $bien = $this->bienForAgent($id);
        try {
            $bien->supprimer($_SESSION['user_id']);
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        }
        flash('Le bien a été archivé. Son historique est conservé.');
        redirect_to('/agent/biens');
    }

    public function createBien()
    {
        $upload = $this->inspectPhotos($_FILES['photos'] ?? null, self::MAX_BIEN_PHOTOS);
        $error = $this->validateBien();
        if ($error === '') {
            $error = $upload['error'];
        }
        if ($error !== '') {
            $this->renderBienForm(null, [], $error, false, 422);
            return;
        }
        $photoPaths = $this->storePhotos($upload['files']);
        try {
            (new Bien(Flight::db()))->publier($_SESSION['user_id'], $this->bienData(), $photoPaths);
        } catch (\Throwable $error) {
            $this->deleteStoredPhotos($photoPaths);
            throw $error;
        }
        flash('Le bien a été publié.');
        redirect_to('/agent/biens');
    }

    public function bienEditForm($id)
    {
        $bien = $this->bienForAgent($id);
        $photos = (new BienPhoto(Flight::db()))->getByBienIdList($bien->id);
        $this->renderBienForm($bien, $photos, '', true);
    }

    public function updateBien($id)
    {
        $bien = $this->bienForAgent($id);
        $photos = (new BienPhoto(Flight::db()))->getByBienIdList($bien->id);
        $removals = $this->requestedPhotoRemovals($photos);
        if ($removals['error'] !== '') {
            $this->renderBienForm($bien, $photos, $removals['error'], true, 422);
            return;
        }
        $remainingPhotos = max(0, self::MAX_BIEN_PHOTOS - count($photos) + count($removals['ids']));
        $upload = $this->inspectPhotos($_FILES['photos'] ?? null, $remainingPhotos);
        $error = $this->validateBien();
        if ($error === '') {
            $error = $upload['error'];
        }
        if ($error !== '') {
            $this->renderBienForm($bien, $photos, $error, true, 422, $removals['selected']);
            return;
        }

        $photoPaths = $this->storePhotos($upload['files']);
        try {
            $removedPhotoPaths = $bien->updateDetails($this->bienData(), $photoPaths, $removals['ids']);
        } catch (\Throwable $error) {
            $this->deleteStoredPhotos($photoPaths);
            throw $error;
        }
        $this->deleteStoredPhotos($removedPhotoPaths);
        flash('Les informations du bien ont été mises à jour.');
        redirect_to('/biens/' . $bien->id);
    }

    public function confirmVisite($id)
    {
        $visite = (new Visite(Flight::db()))->getById($id);
        if (!$visite->id) {
            stop_request(404, 'Visite introuvable.');
        }
        $bien = (new Bien(Flight::db()))->getBienAgent($_SESSION['user_id'], $visite->bien_id);
        if (!$bien->id) {
            stop_request(403, 'Cette visite ne concerne pas un de vos biens.');
        }
        if ($visite->statut !== 'EN_ATTENTE' || $bien->statut !== 'DISPONIBLE') {
            stop_request(409, 'Cette visite ne peut plus être confirmée.');
        }
        $visite->markConfirmee($_SESSION['user_id']);
        flash('La visite est confirmée.');
        redirect_to('/agent/visites');
    }

    public function refuserVisite($id)
    {
        $visite = (new Visite(Flight::db()))->getById($id);
        if (!$visite->id) {
            stop_request(404, 'Visite introuvable.');
        }
        $bien = (new Bien(Flight::db()))->getBienAgent($_SESSION['user_id'], $visite->bien_id);
        if (!$bien->id) {
            stop_request(403, 'Cette visite ne concerne pas un de vos biens.');
        }
        if ($visite->statut !== 'EN_ATTENTE' || $bien->statut !== 'DISPONIBLE') {
            stop_request(409, 'Cette visite ne peut plus être confirmée.');
        }
        $visite->markRefused($_SESSION['user_id']);
        flash('La visite est confirmée.');
        redirect_to('/agent/visites');
    }
    public function refuserVisite($id)
    {
        $visite = (new Visite(Flight::db()))->getById($id);
        if (!$visite->id) {
            stop_request(404, 'Visite introuvable.');
        }
        $bien = (new Bien(Flight::db()))->getBienAgent($_SESSION['user_id'], $visite->bien_id);
        if (!$bien->id) {
            stop_request(403, 'Cette visite ne concerne pas un de vos biens.');
        }
        if ($visite->statut !== 'EN_ATTENTE' || $bien->statut !== 'DISPONIBLE') {
            stop_request(409, 'Cette visite ne peut plus être confirmée.');
        }
        $visite->markRefused();
        flash('La visite est confirmée.');
        redirect_to('/agent/visites');
    }

    private function visiteForContrat($id)
    {
        $visite = (new Visite(Flight::db()))->getById($id);
        if (!$visite->id) {
            stop_request(404, 'Visite introuvable.');
        }
        $bien = (new Bien(Flight::db()))->getBienAgent($_SESSION['user_id'], $visite->bien_id);
        if (!$bien->id) {
            stop_request(403, 'Ce bien ne vous appartient pas.');
        }
        if ($visite->statut !== 'CONFIRMEE' || $bien->statut !== 'DISPONIBLE') {
            stop_request(409, 'Une visite confirmée sur un bien disponible est nécessaire.');
        }
        $client = (new User(Flight::db()))->getClientActif($visite->client_id);
        if (!$client->id) {
            stop_request(409, 'Ce client n’est plus disponible.');
        }
        return ['visite' => $visite, 'bien' => $bien, 'client' => $client];
    }

    public function contratForm($id)
    {
        $data = $this->visiteForContrat($id);
        $data['title'] = 'Créer le bail';
        $data['error'] = '';
        page('agent/contrat', $data);
    }

    public function createContrat($id)
    {
        $data = $this->visiteForContrat($id);
        $error = $this->validateContrat();
        if ($error !== '') {
            $data['title'] = 'Créer le bail';
            $data['error'] = $error;
            page('agent/contrat', $data, 422);
            return;
        }

        try {
            (new Contrat(Flight::db()))->creerDepuisVisite(
                $id,
                $_SESSION['user_id'],
                input('date_debut'),
                input('jour_echeance'),
                input('loyer_fixe'),
                input('caution_versee')
            );
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        }
        flash('Le bail est créé et la première échéance a été ajoutée.');
        redirect_to('/agent/contrats');
    }

    public function resolveIncident($id)
    {
        $incident = (new Incident(Flight::db()))->getById($id);
        if (!$incident->id) {
            stop_request(404, 'Incident introuvable.');
        }
        $contrat = (new Contrat(Flight::db()))->getByAgentId($_SESSION['user_id'], $incident->contrat_id);
        if (!$contrat->id) {
            stop_request(403, 'Cet incident ne concerne pas un de vos contrats.');
        }
        if ($incident->statut === 'RESOLU') {
            stop_request(409, 'Cet incident est déjà résolu.');
        }
        if (input('commentaire_resolution') === '') {
            stop_request(422, 'Précisez comment l’incident a été résolu.');
        }
        $incident->markResolu(input('commentaire_resolution'));
        flash('L’incident a été résolu.');
        redirect_to('/agent/incidents');
    }

    private function renderBienForm($bien, $photos, $error, $isEdit, $status = 200, $removePhotoIds = [])
    {
        page('agent/bien', [
            'title' => $isEdit ? 'Modifier le bien' : 'Ajouter un bien',
            'error' => $error,
            'types' => (new TypeBien(Flight::db()))->getAll(),
            'bien' => $bien,
            'photos' => $photos,
            'isEdit' => $isEdit,
            'removePhotoIds' => $removePhotoIds,
        ], $status);
    }

    private function requestedPhotoRemovals($photos)
    {
        $requested = $_POST['remove_photos'] ?? [];
        if (!is_array($requested)) {
            return ['ids' => [], 'selected' => [], 'error' => 'La sélection des photos à supprimer est invalide.'];
        }

        $existingIds = [];
        foreach ($photos as $photo) {
            $existingIds[(string) $photo->id] = true;
        }

        $ids = [];
        foreach ($requested as $id) {
            if (!is_string($id) || !ctype_digit($id) || (int) $id < 1 || !isset($existingIds[(string) (int) $id])) {
                return ['ids' => [], 'selected' => [], 'error' => 'La sélection des photos à supprimer est invalide.'];
            }
            $ids[(int) $id] = true;
        }

        $selected = array_map('strval', array_keys($ids));
        return ['ids' => array_keys($ids), 'selected' => $selected, 'error' => ''];
    }

    private function bienForAgent($id)
    {
        $bien = (new Bien(Flight::db()))->getBienAgent($_SESSION['user_id'], $id);
        if ($bien->id) {
            return $bien;
        }

        $existing = (new Bien(Flight::db()))->getById($id);
        if (!$existing->id || $existing->deleted_at !== null) {
            stop_request(404, 'Bien introuvable.');
        }
        stop_request(403, 'Vous ne gérez pas ce bien.');
    }

    private function bienData()
    {
        return [
            'titre' => input('titre'),
            'description' => input('description'),
            'type_bien' => input('type_bien'),
            'quartier' => input('quartier'),
            'adresse' => input('adresse'),
            'surface_m2' => input('surface_m2'),
            'nb_pieces' => input('nb_pieces'),
            'meuble' => input('meuble'),
            'loyer_mensuel' => input('loyer_mensuel'),
            'caution' => input('caution'),
        ];
    }

    private function inspectPhotos($uploads, $maximum)
    {
        if ($uploads === null) {
            return ['files' => [], 'error' => ''];
        }
        if (
            !is_array($uploads)
            || !isset($uploads['error'], $uploads['tmp_name'], $uploads['size'])
            || !is_array($uploads['error'])
            || !is_array($uploads['tmp_name'])
            || !is_array($uploads['size'])
        ) {
            return ['files' => [], 'error' => 'Le téléversement des photos est invalide.'];
        }

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $files = [];

        foreach ($uploads['error'] as $index => $uploadError) {
            if (!is_numeric($uploadError)) {
                return ['files' => [], 'error' => 'Le téléversement des photos est invalide.'];
            }
            $uploadError = (int) $uploadError;
            if ($uploadError === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($uploadError !== UPLOAD_ERR_OK) {
                $message = $uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE
                    ? 'Chaque photo doit peser au maximum 5 Mo.'
                    : 'Une photo n’a pas pu être téléversée.';
                return ['files' => [], 'error' => $message];
            }

            $temporaryPath = $uploads['tmp_name'][$index] ?? '';
            $size = $uploads['size'][$index] ?? 0;
            if (!is_string($temporaryPath) || !is_numeric($size) || (int) $size < 1) {
                return ['files' => [], 'error' => 'Le téléversement des photos est invalide.'];
            }
            if ((int) $size > self::MAX_PHOTO_BYTES) {
                return ['files' => [], 'error' => 'Chaque photo doit peser au maximum 5 Mo.'];
            }
            if (!is_uploaded_file($temporaryPath)) {
                return ['files' => [], 'error' => 'Le fichier téléversé est invalide.'];
            }

            $imageInfo = @getimagesize($temporaryPath);
            $mimeType = $finfo->file($temporaryPath);
            if (!$imageInfo || !isset($allowedTypes[$mimeType]) || ($imageInfo['mime'] ?? '') !== $mimeType) {
                return ['files' => [], 'error' => 'Utilisez uniquement des images JPG, PNG ou WEBP valides.'];
            }
            if ($imageInfo[0] > 10000 || $imageInfo[1] > 10000 || $imageInfo[0] * $imageInfo[1] > 40000000) {
                return ['files' => [], 'error' => 'La résolution de la photo est trop élevée.'];
            }

            $files[] = ['temporaryPath' => $temporaryPath, 'extension' => $allowedTypes[$mimeType]];
            if (count($files) > $maximum) {
                return ['files' => [], 'error' => 'Un bien ne peut pas avoir plus de 10 photos.'];
            }
        }

        return ['files' => $files, 'error' => ''];
    }

    private function storePhotos($files)
    {
        $directory = dirname(__DIR__, 2) . '/public/uploads/biens';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new \RuntimeException('Impossible de créer le dossier de photos.');
        }

        $storedPaths = [];
        try {
            foreach ($files as $file) {
                $filename = bin2hex(random_bytes(16)) . '.' . $file['extension'];
                if (!move_uploaded_file($file['temporaryPath'], $directory . '/' . $filename)) {
                    throw new \RuntimeException('Impossible d’enregistrer une photo téléversée.');
                }
                $storedPaths[] = 'uploads/biens/' . $filename;
            }
        } catch (\Throwable $error) {
            $this->deleteStoredPhotos($storedPaths);
            throw $error;
        }

        return $storedPaths;
    }

    private function deleteStoredPhotos($paths)
    {
        $directory = dirname(__DIR__, 2) . '/public/uploads/biens/';
        foreach ($paths as $path) {
            if (!preg_match('/\Auploads\/biens\/[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $path)) {
                continue;
            }
            $file = $directory . basename($path);
            if (is_file($file) && !unlink($file)) {
                error_log('Unable to remove uploaded property photo: ' . $file);
            }
        }
    }

    private function validateBien()
    {
        $types = new TypeBien(Flight::db());
        $error = '';
        if (input('titre') === '' || input('quartier') === '' || input('adresse') === '') {
            $error = 'Le titre, le quartier et l’adresse sont obligatoires.';
        } elseif (!$types->isValid(input('type_bien'))) {
            $error = 'Choisissez un type de bien valide.';
        } elseif (!valid_amount(input('surface_m2')) || !valid_amount(input('loyer_mensuel')) || !valid_amount(input('caution'), true)) {
            $error = 'Vérifiez la surface, le loyer et la caution.';
        } elseif (!ctype_digit(input('nb_pieces')) || (int) input('nb_pieces') < 1) {
            $error = 'Le bien doit avoir au moins une pièce.';
        }
        return $error;
    }

    private function validateContrat()
    {
        $error = '';
        if (!valid_date(input('date_debut'))) {
            $error = 'Indiquez une date de début valide.';
        } elseif (!ctype_digit(input('jour_echeance')) || (int) input('jour_echeance') < 1 || (int) input('jour_echeance') > 28) {
            $error = 'Le jour d’échéance doit être compris entre 1 et 28.';
        } elseif (!valid_amount(input('loyer_fixe')) || !valid_amount(input('caution_versee'), true)) {
            $error = 'Vérifiez le montant du loyer et de la caution versée.';
        }
        return $error;
    }
}
