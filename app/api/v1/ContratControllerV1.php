<?php

namespace app\api\v1;

use Flight;
use App\Model\Contrat;

class ContratControllerV1
{
    public static function lister(): void
    {
        $liste = Contrat::lister();
        Flight::json($liste);
    }

    public static function lire(int $id): void
    {
        $contrat = Contrat::trouver($id);
        Flight::json($contrat);
    }
}
