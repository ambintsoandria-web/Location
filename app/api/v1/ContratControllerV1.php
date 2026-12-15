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

        $erreurs = Contrat::valider($data);
        if (!empty($erreurs)) {
            $msg = implode(' ; ', array_map(
                fn($key, $value) => "$key : $value",
                array_keys($erreurs),
                $erreurs
            ));;
            Reponse::erreur($msg, 404);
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

        $erreurs = Contrat::valider($data);
        if (!empty($erreurs)) {
            $msg = implode(' ; ', array_map(
                fn($key, $value) => "$key : $value",
                array_keys($erreurs),
                $erreurs
            ));;
            Reponse::erreur($msg, 404);
            return;
        }

        try {
            $db = Flight::db();
            $contrat = (new Contrat($db))->createContrat(
                $data['bien_id'],
                $data['locataire_id'],
                $data['agent_id'],
                $data['date_debut'],
                $data['jour_echeance'] ?? 5,
                $data['loyer_fixe'],
                $data['caution_versee'] ?? 0
            );
            $id = $contrat->id;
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
