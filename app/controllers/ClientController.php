<?php

namespace app\controllers;

use App\Model\Bien;
use App\Model\Visite;
use App\Model\Contrat;
use App\Model\PaiementLoyer;
use App\Model\Incident;
use Flight;

class ClientController
{
    public function logement()
    {
        $userId = $_SESSION['user_id'];
        $db = Flight::db();
        (new PaiementLoyer($db))->refreshRetards();
        $active = (new Contrat($db))->getActifClient($userId);
        $bien = $active->id ? (new Bien($db))->getById($active->bien_id) : null;
        page('client/dashboard', [
            'title' => 'Mon logement',
            'sectionTitle' => 'Mon logement',
            'section' => 'logement',
            'active' => $active,
            'activeBien' => $bien,
        ]);
    }

    public function visites()
    {
        $userId = $_SESSION['user_id'];
        $db = Flight::db();
        (new PaiementLoyer($db))->refreshRetards();
        $visites = (new Visite($db))->getByClient($userId);
        page('client/dashboard', [
            'title' => 'Mes visites',
            'sectionTitle' => 'Mes visites',
            'section' => 'visites',
            'visites' => $visites,
        ]);
    }

    public function loyers()
    {
        $userId = $_SESSION['user_id'];
        $paiement = new PaiementLoyer(Flight::db());
        $paiement->refreshRetards();
        page('client/dashboard', [
            'title' => 'Mes loyers',
            'sectionTitle' => 'Mes loyers',
            'section' => 'loyers',
            'loyers' => $paiement->getByClient($userId),
            'totalDu' => $paiement->getTotalClient($userId),
        ]);
    }

    public function incidents()
    {
        $userId = $_SESSION['user_id'];
        $db = Flight::db();
        (new PaiementLoyer($db))->refreshRetards();
        $active = (new Contrat($db))->getActifClient($userId);
        $incidents = (new Incident($db))->getByClient($userId);
        page('client/dashboard', [
            'title' => 'Mes incidents',
            'sectionTitle' => 'Mes incidents',
            'section' => 'incidents',
            'active' => $active,
            'incidents' => $incidents,
        ]);
    }

    public function dashboard()
    {
        $userId = $_SESSION['user_id'];
        $db = Flight::db();
        $paiement = new PaiementLoyer($db);
        $paiement->refreshRetards();
        $active = (new Contrat($db))->getActifClient($userId);
        $bien = $active->id ? (new Bien($db))->getById($active->bien_id) : null;
        page('client/dashboard', [
            'title' => 'Mon espace',
            'sectionTitle' => 'Mon espace',
            'section' => 'overview',
            'visites' => (new Visite($db))->getByClient($userId),
            'active' => $active,
            'activeBien' => $bien,
            'totalDu' => $paiement->getTotalClient($userId),
        ]);
    }

    public function requestVisite($id)
    {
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
