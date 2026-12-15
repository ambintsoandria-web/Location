<?php

namespace app\api\v1;

use Flight;
use App\Model\Contrat;
use App\api\Reponse;

class ContratControllerV1
{
    public static function presenter(array $c)
    {
        return $c;
    }
    public function modifier($id): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        if (!Contrat::modifier((int) $id, $data)) {
            Reponse::erreur('Contrat introuvable', 404);
            return;
        }

        Flight::json(['message' => 'Contrat modifié', 'id' => (int) $id], 200);
    }
    public function supprimer($id): void
    {
        if (!Contrat::supprimer((int) $id)) {
            Reponse::erreur('Contrat introuvable', 404);
            return;
        }

        Flight::json(['message' => 'Contrat supprimé', 'id' => (int) $id], 200);
    }
    public function create()
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        if (empty($data['visite_id']) || empty($data['agent_id']) || empty($data['date_debut'])) {
            Reponse::erreur('Champs obligatoires manquants', 400);
            return;
        }

        try {
            $db = Flight::db();
            (new Contrat($db))->creerDepuisVisite(
                (int) $data['visite_id'],
                (int) $data['agent_id'],
                $data['date_debut'],
                (int) ($data['jour_echeance'] ?? 5),
                (float) ($data['loyer_fixe'] ?? 0),
                (float) ($data['caution_versee'] ?? 0)
            );

            $id = $db->query("SELECT MAX(id) FROM contrats")->fetchColumn();

            Flight::response()->header('Location', "/api/v1/contrats/$id");
            Flight::json(['id' => (int) $id], 201);
        } catch (\Throwable $error) {
            Reponse::erreur($error->getMessage(), 400);
        }
    }
    public static function lister(): void
    {
        $liste = Contrat::lister();
        Flight::json($liste);
    }

    public static function lire($id): void
    {
        $contrat = Contrat::trouver((int) $id);
        if (!$contrat) {
            Reponse::erreur('Contrat introuvable', 404);
            return;
        }
        Flight::json($contrat);
    }
}
