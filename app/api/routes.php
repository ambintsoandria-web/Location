<?php
use app\api\v1\ContratControllerV1;
use app\api\v2\ContratControllerV2;

use app\api\Reponse;
use app\api\DeprecationMiddleware;

Flight::group('/api/v1', function () {
    Flight::route('POST /contrats', [ContratControllerV1::class, 'create']);
    Flight::route('DELETE /contrats/@id', [ContratControllerV1::class, 'supprimer']);
    Flight::route('PUT /contrats/@id', [ContratControllerV1::class, 'modifier']);
    Flight::route('GET /contrats', [ContratControllerV1::class, 'lister']);
    Flight::route('GET /contrats/@id', [ContratControllerV1::class, 'lire']);
}, [new DeprecationMiddleware()]);

Flight::group('/api/v2', function () {
    Flight::route('POST /contrats', [ContratControllerV2::class, 'create']);
    Flight::route('DELETE /contrats/@id', [ContratControllerV2::class, 'supprimer']);
    Flight::route('PUT /contrats/@id', [ContratControllerV2::class, 'modifier']);
    Flight::route('GET /contrats', [ContratControllerV2::class, 'lister']);
    Flight::route('GET /contrats/@id', [ContratControllerV2::class, 'lire']);
});


Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        Flight::render('404.html');
    }
});
?>
