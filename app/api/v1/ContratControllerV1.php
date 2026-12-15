<?php

namespace app\api\v1;

use Flight;
use App\Model\Contrat;
use App\api\Reponse;

class ContratControllerV1
{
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
