<?php

namespace app\controllers;

use App\Model\Bien;
use App\Model\BienPhoto;
use App\Model\Visite;
use App\Model\Contrat;
use App\Model\PaiementLoyer;
use App\Model\Incident;
use App\Model\User;
use Flight;
use App\Model\TypeBien;

class AgentController
{
    public function dashboard()
    {
        $db = Flight::db();
        $userId = $_SESSION['user_id'];
        $paiement = new PaiementLoyer($db);
        $paiement->refreshRetards();
        page('agent/dashboard', [
            'title' => 'Tableau de bord',
            'biens' => (new Bien($db))->getBiensAgent($userId),
            'visites' => (new Visite($db))->getByAgent($userId),
            'contrats' => (new Contrat($db))->getByAgent($userId),
            'incidents' => (new Incident($db))->getByAgent($userId),
            'loyers' => $paiement->getByAgent($userId),
            'pending' => (new Visite($db))->getPendingAgent($userId),
            'open' => (new Incident($db))->getOpenAgent($userId),
            'totalRetard' => $paiement->getTotalRetardAgent($userId),
        ]);
    }

    public function bienForm()
    {
        page('agent/bien', ['title' => 'Ajouter un bien', 'error' => '', 'types' => (new TypeBien(Flight::db()))->getAll()]);
    }

    public function createBien()
    {
        $types = new TypeBien(Flight::db());
        $error = $this->validateBien();
        if ($error !== '') {
            page('agent/bien', ['title' => 'Ajouter un bien', 'error' => $error, 'types' => $types->getAll()], 422);
            return;
        }
        $data = [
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
            'url_photo' => input('url_photo'),
        ];
        (new Bien(Flight::db()))->publier($_SESSION['user_id'], $data);
        flash('Le bien a été publié.');
        redirect_to('/agent#biens');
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
        $visite->markConfirmee();
        flash('La visite est confirmée.');
        redirect_to('/agent#visites');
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
        redirect_to('/agent#contrats');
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
        redirect_to('/agent#incidents');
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
        } elseif (input('url_photo') !== '' && (!filter_var(input('url_photo'), FILTER_VALIDATE_URL) || parse_url(input('url_photo'), PHP_URL_SCHEME) !== 'https')) {
            $error = 'La photo doit être une adresse HTTPS valide.';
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
