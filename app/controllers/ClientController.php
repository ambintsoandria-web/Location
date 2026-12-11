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
            stop_request(404, 'Visite introuvable.');
        }

        page('visites/detail', [
            'title' => 'Détail de la visite',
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
        $titles = ['overview' => 'Mon espace', 'logement' => 'Mon logement', 'visites' => 'Mes visites', 'loyers' => 'Mes loyers', 'incidents' => 'Mes incidents'];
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
            flash('Veuillez vérifier votre adresse e-mail avant de demander une visite.', 'error');
            redirect_to('/profil');
            return;
        }
        $bien = (new Bien(Flight::db()))->getDisponible($id);
        if (!$bien->id) {
            stop_request(404, 'Ce bien n’est plus disponible.');
        }
        $date = input('date_visite');
        if (!valid_date($date, 'Y-m-d\TH:i') || strtotime($date) <= time()) {
            stop_request(422, 'Choisissez une date et une heure de visite futures.');
        }
        $existing = (new Visite(Flight::db()))->getDemandesClient($bien->id, $_SESSION['user_id']);
        foreach ($existing as $visite) {
            if ($visite->statut === 'EN_ATTENTE' || $visite->statut === 'CONFIRMEE') {
                stop_request(409, 'Vous avez déjà une demande en cours pour ce bien.');
            }
        }
        $visite = new Visite(Flight::db());
        $visite->createVisite($bien->id, $_SESSION['user_id'], $date, input('message_client'));
        flash('Votre demande de visite a été envoyée.');
        redirect_to('/client/visites');
    }

    public function payLoyer($id)
    {
        $loyer = (new PaiementLoyer(Flight::db()))->getById($id);
        if (!$loyer->id) {
            stop_request(404, 'Échéance introuvable.');
        }
        $contrat = (new Contrat(Flight::db()))->getByLocataireId($_SESSION['user_id'], $loyer->contrat_id);
        if (!$contrat->id) {
            stop_request(403, 'Cette échéance ne vous appartient pas.');
        }
        if ($loyer->statut === 'PAYE') {
            stop_request(409, 'Ce loyer a déjà été payé.');
        }
        $modes = ['ESPECES', 'MOBILE_MONEY', 'VIREMENT', 'CHEQUE'];
        if (!in_array(input('mode_paiement'), $modes, true)) {
            stop_request(422, 'Choisissez un mode de paiement valide.');
        }
        $loyer->markPaye(input('mode_paiement'));
        flash('Le règlement de votre loyer a été enregistré.');
        redirect_to('/client/loyers');
    }

    public function createIncident()
    {
        $contrat = (new Contrat(Flight::db()))->getContratActifClient($_SESSION['user_id'], input('contrat_id'));
        if (!$contrat->id) {
            stop_request(403, 'Un contrat actif à votre nom est nécessaire.');
        }
        if (input('titre') === '' || input('description') === '') {
            stop_request(422, 'Le titre et la description sont obligatoires.');
        }
        if (!in_array(input('priorite'), ['BASSE', 'NORMALE', 'URGENTE'], true)) {
            stop_request(422, 'Choisissez une priorité valide.');
        }
        $incident = new Incident(Flight::db());
        $incident->createIncident($contrat->id, input('titre'), input('description'), input('priorite'));
        flash('Votre incident a été transmis à votre agent.');
        redirect_to('/client/incidents');
    }
}
