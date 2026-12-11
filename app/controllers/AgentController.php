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
            stop_request(404, traduire('error.visit_not_found'));
        }

        $isAdmin = ($_SESSION['role'] ?? '') === 'ADMIN';
        if (!$isAdmin && (int) $visite->agent_id !== (int) $_SESSION['user_id']) {
            stop_request(403, traduire('error.not_assigned_property'));
        }

        $basePath = $isAdmin ? '/admin' : '/agent';
        page('visites/detail', [
            'title' => traduire('visit_detail.history'),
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
        $titles = [
            'overview' => traduire('dashboard.overview'),
            'biens' => traduire($isAdmin ? 'properties.all' : 'properties.mine'),
            'visites' => traduire($isAdmin ? 'visits.all' : 'visits.requests'),
            'contrats' => traduire($isAdmin ? 'contracts.all' : 'contracts.rental'),
            'loyers' => traduire($isAdmin ? 'rents.all' : 'rents.tracking'),
            'incidents' => traduire('issues.title'),
        ];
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
                    stop_request(422, traduire('error.year_invalid'));
                }
                $annee = (int) $anneeDemandee;
                if ($annee < 2000 || $annee > $anneeCourante) {
                    stop_request(422, traduire('error.year_range'));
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
            foreach ($evolutionPaiements as $mois) {
                $date = \DateTimeImmutable::createFromFormat('!Y-m', $mois->month);
                $mois->label = traduire('month_short.' . $date->format('m'));
                $mois->height = $maxPaiementMensuel > 0 && $mois->total > 0
                    ? max(2, round($mois->total / $maxPaiementMensuel * 100, 2))
                    : 0;
            }
        }
        $bien = new Bien($db);
        $visite = new Visite($db);
        $contrat = new Contrat($db);
        $incidents = new Incident($db);
        $isFilteredList = in_array($section, ['biens', 'visites', 'contrats', 'loyers', 'incidents'], true);
        $biens = [];
        $visites = [];
        $contrats = [];
        $incidentList = [];
        $loyers = [];
        $agents = [];
        $types = [];
        $filters = [
            'q' => query_input('q'),
            'statut' => query_input('statut'),
            'date' => query_input('date'),
            'date_debut' => query_input('date_debut'),
            'date_fin' => query_input('date_fin'),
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
                'biens' => ['DISPONIBLE' => 'status.DISPONIBLE', 'LOUE' => 'status.LOUE', 'MAINTENANCE' => 'status.MAINTENANCE'],
                'visites' => ['EN_ATTENTE' => 'status.EN_ATTENTE', 'CONFIRMEE' => 'status.CONFIRMEE', 'EFFECTUEE' => 'status.EFFECTUEE', 'ANNULEE' => 'status.ANNULEE'],
                'contrats' => ['ACTIF' => 'status.ACTIF', 'TERMINE' => 'status.TERMINE', 'RESILIE' => 'status.RESILIE'],
                'loyers' => ['EN_ATTENTE' => 'status.EN_ATTENTE', 'EN_RETARD' => 'status.EN_RETARD', 'PAYE' => 'status.PAYE'],
                'incidents' => ['OUVERT' => 'status.OUVERT', 'RESOLU' => 'status.RESOLU'],
            ][$section];
            $sortOptions = [
                'biens' => ['recent' => 'sort.newest', 'loyer_asc' => 'sort.rent_asc', 'loyer_desc' => 'sort.rent_desc'],
                'visites' => ['recent' => 'sort.newest', 'date_asc' => 'sort.date_asc', 'date_desc' => 'sort.date_desc'],
                'contrats' => ['recent' => 'sort.newest', 'date_asc' => 'sort.start_asc', 'date_desc' => 'sort.start_desc'],
                'loyers' => ['recent' => 'sort.newest', 'due_asc' => 'sort.due_asc', 'due_desc' => 'sort.due_desc'],
                'incidents' => ['recent' => 'sort.newest', 'date_asc' => 'sort.date_asc', 'date_desc' => 'sort.date_desc'],
            ][$section];

            if (!isset($sortOptions[$filters['tri']])) {
                $filters['tri'] = 'recent';
            }
            if (!isset($statusOptions[$filters['statut']])) {
                $filters['statut'] = '';
            }
            if ($section === 'visites' && $filters['date'] !== '' && !valid_date($filters['date'])) {
                $filters['date'] = '';
            }
            if ($section === 'incidents') {
                foreach (['date_debut', 'date_fin'] as $dateFilter) {
                    if ($filters[$dateFilter] !== '' && !valid_date($filters[$dateFilter])) {
                        $filters[$dateFilter] = '';
                    }
                }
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
            } elseif ($section === 'incidents') {
                $total = $incidents->getListCount($filters, $listAgentId);
                $pages = max(1, (int) ceil($total / 10));
                $pageNumber = min($pages, max(1, (int) query_input('page')));
                $incidentList = $incidents->getListPage($filters, $pageNumber, $listAgentId);
            } else {
                $filterMonthOptions = [
                    ['value' => '01', 'label' => 'month.01'],
                    ['value' => '02', 'label' => 'month.02'],
                    ['value' => '03', 'label' => 'month.03'],
                    ['value' => '04', 'label' => 'month.04'],
                    ['value' => '05', 'label' => 'month.05'],
                    ['value' => '06', 'label' => 'month.06'],
                    ['value' => '07', 'label' => 'month.07'],
                    ['value' => '08', 'label' => 'month.08'],
                    ['value' => '09', 'label' => 'month.09'],
                    ['value' => '10', 'label' => 'month.10'],
                    ['value' => '11', 'label' => 'month.11'],
                    ['value' => '12', 'label' => 'month.12'],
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
            'incidents' => $section === 'incidents' ? $incidentList : $incidents->getByAgent($userId),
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
        page('agent/delete', ['title' => traduire('archive.title'), 'bien' => $bien]);
    }

    public function deleteBien($id)
    {
        $bien = $this->bienForAgent($id);
        try {
            $bien->supprimer($_SESSION['user_id']);
        } catch (\DomainException $error) {
            stop_request($error->getCode(), $error->getMessage());
        }
        flash(traduire('message.property_archived'));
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
        flash(traduire('message.property_published'));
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
        flash(traduire('message.property_updated'));
        redirect_to('/biens/' . $bien->id);
    }

    public function confirmVisite($id)
    {
        $visite = (new Visite(Flight::db()))->getById($id);
        if (!$visite->id) {
            stop_request(404, traduire('error.visit_not_found'));
        }
        $bien = (new Bien(Flight::db()))->getBienAgent($_SESSION['user_id'], $visite->bien_id);
        if (!$bien->id) {
            stop_request(403, traduire('error.not_assigned_property'));
        }
        if ($visite->statut !== 'EN_ATTENTE' || $bien->statut !== 'DISPONIBLE') {
            stop_request(409, traduire('error.visit_unconfirmable'));
        }
        $visite->markConfirmee($_SESSION['user_id']);
        flash(traduire('message.visit_confirmed'));
        redirect_to('/agent/visites');
    }

    public function refuserVisite($id)
    {
        $visite = (new Visite(Flight::db()))->getById($id);
        if (!$visite->id) {
            stop_request(404, traduire('error.visit_not_found'));
        }
        $bien = (new Bien(Flight::db()))->getBienAgent($_SESSION['user_id'], $visite->bien_id);
        if (!$bien->id) {
            stop_request(403, traduire('error.not_assigned_property'));
        }
        if ($visite->statut !== 'EN_ATTENTE' || $bien->statut !== 'DISPONIBLE') {
            stop_request(409, traduire('error.visit_unconfirmable'));
        }
        $visite->markRefused($_SESSION['user_id']);
        flash(traduire('message.visit_confirmed'));
        redirect_to('/agent/visites');
    }

    private function visiteForContrat($id)
    {
        $visite = (new Visite(Flight::db()))->getById($id);
        if (!$visite->id) {
            stop_request(404, traduire('error.visit_not_found'));
        }
        $bien = (new Bien(Flight::db()))->getBienAgent($_SESSION['user_id'], $visite->bien_id);
        if (!$bien->id) {
            stop_request(403, traduire('error.not_owner'));
        }
        if ($visite->statut !== 'CONFIRMEE' || $bien->statut !== 'DISPONIBLE') {
            stop_request(409, traduire('error.confirmed_visit_required'));
        }
        $client = (new User(Flight::db()))->getClientActif($visite->client_id);
        if (!$client->id) {
            stop_request(409, traduire('error.client_unavailable'));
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
        flash(traduire('message.lease_created'));
        redirect_to('/agent/contrats');
    }

    public function resolveIncident($id)
    {
        $incident = (new Incident(Flight::db()))->getById($id);
        if (!$incident->id) {
            stop_request(404, traduire('error.incident_not_found'));
        }
        $contrat = (new Contrat(Flight::db()))->getByAgentId($_SESSION['user_id'], $incident->contrat_id);
        if (!$contrat->id) {
            stop_request(403, traduire('error.incident_not_owned'));
        }
        if ($incident->statut === 'RESOLU') {
            stop_request(409, traduire('error.incident_resolved'));
        }
        if (input('commentaire_resolution') === '') {
            stop_request(422, traduire('error.resolution_required'));
        }
        $incident->markResolu(input('commentaire_resolution'));
        flash(traduire('message.incident_resolved'));
        redirect_to('/agent/incidents');
    }

    private function renderBienForm($bien, $photos, $error, $isEdit, $status = 200, $removePhotoIds = [])
    {
        page('agent/bien', [
            'title' => traduire($isEdit ? 'property_form.edit_title' : 'property_form.add_title'),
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
            return ['ids' => [], 'selected' => [], 'error' => traduire('upload.selection_invalid')];
        }

        $existingIds = [];
        foreach ($photos as $photo) {
            $existingIds[(string) $photo->id] = true;
        }

        $ids = [];
        foreach ($requested as $id) {
            if (!is_string($id) || !ctype_digit($id) || (int) $id < 1 || !isset($existingIds[(string) (int) $id])) {
                return ['ids' => [], 'selected' => [], 'error' => traduire('upload.selection_invalid')];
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
            stop_request(404, traduire('error.property_not_found'));
        }
        stop_request(403, traduire('error.not_manage_property'));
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
            return ['files' => [], 'error' => traduire('upload.invalid')];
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
                return ['files' => [], 'error' => traduire('upload.invalid')];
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
                return ['files' => [], 'error' => traduire('upload.invalid')];
            }
            if ((int) $size > self::MAX_PHOTO_BYTES) {
                return ['files' => [], 'error' => traduire('upload.too_large')];
            }
            if (!is_uploaded_file($temporaryPath)) {
                return ['files' => [], 'error' => traduire('upload.file_invalid')];
            }

            $imageInfo = @getimagesize($temporaryPath);
            $mimeType = $finfo->file($temporaryPath);
            if (!$imageInfo || !isset($allowedTypes[$mimeType]) || ($imageInfo['mime'] ?? '') !== $mimeType) {
                return ['files' => [], 'error' => traduire('upload.type_invalid')];
            }
            if ($imageInfo[0] > 10000 || $imageInfo[1] > 10000 || $imageInfo[0] * $imageInfo[1] > 40000000) {
                return ['files' => [], 'error' => traduire('upload.resolution_too_large')];
            }

            $files[] = ['temporaryPath' => $temporaryPath, 'extension' => $allowedTypes[$mimeType]];
            if (count($files) > $maximum) {
                return ['files' => [], 'error' => traduire('upload.max_photos')];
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
            $error = traduire('error.property_required_fields');
        } elseif (!$types->isValid(input('type_bien'))) {
            $error = traduire('error.property_type_invalid');
        } elseif (!valid_amount(input('surface_m2')) || !valid_amount(input('loyer_mensuel')) || !valid_amount(input('caution'), true)) {
            $error = traduire('error.property_amounts_invalid');
        } elseif (!ctype_digit(input('nb_pieces')) || (int) input('nb_pieces') < 1) {
            $error = traduire('error.property_rooms_required');
        }
        return $error;
    }

    private function validateContrat()
    {
        $error = '';
        if (!valid_date(input('date_debut'))) {
            $error = traduire('error.lease_start_invalid');
        } elseif (!ctype_digit(input('jour_echeance')) || (int) input('jour_echeance') < 1 || (int) input('jour_echeance') > 28) {
            $error = traduire('error.lease_due_day_invalid');
        } elseif (!valid_amount(input('loyer_fixe')) || !valid_amount(input('caution_versee'), true)) {
            $error = traduire('error.lease_amounts_invalid');
        }
        return $error;
    }
}
