<?php

namespace app\controllers;

use App\Model\Bien;
use App\Model\Visite;
use App\Model\Contrat;
use App\Model\PaiementLoyer;
use App\Model\Incident;
use App\Model\HistoriqueStatutVisite;
use Flight;

class ClientController
{
    public function logement()
    {
        $this->dashboard('logement');
    }

    public function visites()
    {
        $this->dashboard('visites');
    }

    public function visiteDetails($id)
    {
        $db = Flight::db();
        $visite = (new Visite($db))->getDetailsById($id);
        if (!$visite || (int) $visite->client_id !== (int) $_SESSION['user_id']) {
            stop_request(404, traduire('error.visit_not_found'));
        }

        page('visites/detail', [
            'title' => traduire('visit_detail.history'),
            'visite' => $visite,
            'historique' => (new HistoriqueStatutVisite($db))->getByVisiteId($id),
            'isClient' => true,
            'backUrl' => '/client/visites',
        ]);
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
        $titles = [
            'overview' => traduire('nav.workspace.personal'),
            'logement' => traduire('nav.my_housing'),
            'visites' => traduire('nav.my_visits'),
            'loyers' => traduire('nav.my_rents'),
            'incidents' => traduire('nav.my_incidents'),
        ];
        $db = Flight::db();
        $userId = $_SESSION['user_id'];
        $paiement = new PaiementLoyer($db);
        $paiement->refreshRetards();
        $active = (new Contrat($db))->getActifClient($userId);
        $bien = $active->id ? (new Bien($db))->getById($active->bien_id) : null;
        page('client/dashboard', [
            'title' => $titles[$section],
            'sectionTitle' => $titles[$section],
            'section' => $section,
            'visites' => (new Visite($db))->getByClient($userId),
            'active' => $active,
            'activeBien' => $bien,
            'loyers' => $paiement->getByClient($userId),
            'incidents' => (new Incident($db))->getByClient($userId),
            'totalDu' => $paiement->getTotalClient($userId),
        ]);
    }

    public function requestVisite($id)
    {
        if (empty($_SESSION['user']['email_verified_at'])) {
            flash(traduire('error.email_verification_required'), 'error');
            redirect_to('/profil');
            return;
        }
        $bien = (new Bien(Flight::db()))->getDisponible($id);
        if (!$bien->id) {
            stop_request(404, traduire('error.property_unavailable'));
        }
        $date = input('date_visite');
        if (!valid_date($date, 'Y-m-d\TH:i') || strtotime($date) <= time()) {
            stop_request(422, traduire('error.future_visit_required'));
        }
        $existing = (new Visite(Flight::db()))->getDemandesClient($bien->id, $_SESSION['user_id']);
        foreach ($existing as $visite) {
            if ($visite->statut === 'EN_ATTENTE' || $visite->statut === 'CONFIRMEE') {
                stop_request(409, traduire('error.visit_already_requested'));
            }
        }
        $visite = new Visite(Flight::db());
        $visite->createVisite($bien->id, $_SESSION['user_id'], $date, input('message_client'));
        flash(traduire('message.visit_requested'));
        redirect_to('/client/visites');
    }

    public function payLoyer($id)
    {
        $loyer = (new PaiementLoyer(Flight::db()))->getById($id);
        if (!$loyer->id) {
            stop_request(404, traduire('error.rent_not_found'));
        }
        $contrat = (new Contrat(Flight::db()))->getByLocataireId($_SESSION['user_id'], $loyer->contrat_id);
        if (!$contrat->id) {
            stop_request(403, traduire('error.rent_not_owned'));
        }
        if ($loyer->statut === 'PAYE') {
            stop_request(409, traduire('error.rent_already_paid'));
        }
        $modes = ['ESPECES', 'MOBILE_MONEY', 'VIREMENT', 'CHEQUE'];
        if (!in_array(input('mode_paiement'), $modes, true)) {
            stop_request(422, traduire('error.payment_method_invalid'));
        }
        $loyer->markPaye(input('mode_paiement'));
        flash(traduire('message.rent_paid'));
        redirect_to('/client/loyers');
    }

    public function createIncident()
    {
        $contrat = (new Contrat(Flight::db()))->getContratActifClient($_SESSION['user_id'], input('contrat_id'));
        if (!$contrat->id) {
            stop_request(403, traduire('error.active_contract_required'));
        }
        if (input('titre') === '' || input('description') === '') {
            stop_request(422, traduire('error.required_title_description'));
        }
        if (!in_array(input('priorite'), ['BASSE', 'NORMALE', 'URGENTE'], true)) {
            stop_request(422, traduire('error.priority_invalid'));
        }
        $incident = new Incident(Flight::db());
        $incident->createIncident($contrat->id, input('titre'), input('description'), input('priorite'));
        flash(traduire('message.incident_sent'));
        redirect_to('/client/incidents');
    }
}
