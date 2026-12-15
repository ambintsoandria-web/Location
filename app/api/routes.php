<?php
use app\api\v1\ContratControllerV1;

Flight::group('/api/v1', function () {
    Flight::route('GET /contrats',      [ContratControllerV1::class, 'lister']);
    Flight::route('GET /contrats/@id',  [ContratControllerV1::class, 'lire']);
});
