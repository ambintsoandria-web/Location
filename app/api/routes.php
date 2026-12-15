<?php
use app\api\v1\ContratControllerV1;

Flight::group('/api/v1', function () {
    Flight::route('GET /contrats', [ContratControllerV1::class, 'lister']);
    Flight::route('GET /contrats/@id', [ContratControllerV1::class, 'lire']);
});

Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        // page 404 HTML existante
        Flight::render('404.html');
    }
});
?>