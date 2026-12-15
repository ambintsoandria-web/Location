<?php

namespace app\api\v2;

use Flight;
use App\Model\Contrat;

class ContratControllerV2
{
    private static function erreurV2(string $code, string $message, int $status, array $champs = []): void
    {
        Flight::json([
            'erreur' => [
                'code' => $code,
                'message' => $message,
                'champs' => (object) $champs,
            ]
        ], $status);
    }

    public static function presenter($c): array
    {
        return [
            'id' => (int) $c['id'],
            'numero_contrat' => $c['numero_bail'],
            'bien_id' => (int) $c['bien_id'],
            'locataire_id' => (int) $c['locataire_id'],
            'agent_id' => (int) $c['agent_id'],
            'date_contrat' => $c['date_debut'],
            'date_fin' => $c['date_fin'],
            'jour_echeance' => (int) $c['jour_echeance'],
            'loyer_fixe' => ['valeur' => (float) $c['loyer_fixe'], 'devise' => 'MGA'],
            'caution_versee' => ['valeur' => (float) $c['caution_versee'], 'devise' => 'MGA'],
            'statut' => $c['statut'],
            'created_at' => $c['created_at'],
        ];
    }

    public static function lister(): void
    {
        $page = max(1, (int) (Flight::request()->query->page ?? 1));
        $limite = max(1, (int) (Flight::request()->query->limite ?? 10));
        $statut = Flight::request()->query->statut ?? null;

        if ($statut !== null && $statut !== '' && !in_array(strtoupper($statut), ['ACTIF', 'TERMINE', 'RESILIE'], true)) {
            self::erreurV2('VALIDATION', 'Paramètre statut invalide', 400, [
                'statut' => 'Valeurs autorisées : ACTIF, TERMINE, RESILIE'
            ]);
            return;
        }

        $decalage = ($page - 1) * $limite;
        $liste = Contrat::lister($statut, $limite, $decalage);
        $total = Contrat::compter($statut);


        Flight::json([
            'data' => array_map([self::class, 'presenter'], $liste),
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total,
            ]
        ], 200);
    }

    public static function lire($id): void
    {
        $contrat = Contrat::trouver((int) $id);
        if (!$contrat) {
            self::erreurV2('INTROUVABLE', 'Contrat introuvable', 404);
            return;
        }
        Flight::json(['data' => self::presenter($contrat)], 200);
    }

    public function create(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            self::erreurV2('VALIDATION', 'Corps JSON invalide', 400);
            return;
        }

        $champs = [];
        if (empty($data['visite_id']))
            $champs['visite_id'] = 'Champ obligatoire';
        if (empty($data['agent_id']))
            $champs['agent_id'] = 'Champ obligatoire';
        if (empty($data['date_contrat']))
            $champs['date_contrat'] = 'Champ obligatoire';

        if ($champs) {
            self::erreurV2('VALIDATION', 'Champs obligatoires manquants', 400, $champs);
            return;
        }

        try {
            $db = Flight::db();
            (new Contrat($db))->creerDepuisVisite(
                (int) $data['visite_id'],
                (int) $data['agent_id'],
                $data['date_contrat'],
                (int) ($data['jour_echeance'] ?? 5),
                (float) ($data['loyer_fixe']['valeur'] ?? 0),
                (float) ($data['caution_versee']['valeur'] ?? 0)
            );

            $id = (int) $db->query("SELECT MAX(id) FROM contrats")->fetchColumn();
            $contrat = Contrat::trouver($id);

            Flight::response()->header('Location', "/api/v2/contrats/$id");
            Flight::json(['data' => self::presenter($contrat)], 201);
        } catch (\Throwable $error) {
            self::erreurV2('VALIDATION', $error->getMessage(), 400);
        }
    }

    public function modifier($id): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            self::erreurV2('VALIDATION', 'Corps JSON invalide', 400);
            return;
        }
        if (!Contrat::modifier((int) $id, $data)) {
            self::erreurV2('INTROUVABLE', 'Contrat introuvable', 404);
            return;
        }
        $contrat = Contrat::trouver((int) $id);
        Flight::json(['data' => self::presenter($contrat)], 200);
    }

    public function supprimer($id): void
    {
        if (!Contrat::supprimer((int) $id)) {
            self::erreurV2('INTROUVABLE', 'Contrat introuvable', 404);
            return;
        }
        Flight::halt(204);
    }
}
