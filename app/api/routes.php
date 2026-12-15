<?php

require_once __DIR__ . '/../utils/utils.php';

use Fight;
use app\api\v1\CommandeControllerV1;
use app\api\v2\CommandeControllerV2;
use app\api\Reponse;
use app\api\DeprecationMiddleware;

// This wraps all routes in the group with the SecurityHeadersMiddleware

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
    Flight::route('PUT /commandes/@id',  [CommandeControllerV1::class, 'modifier']);
    Flight::route('DELETE /commandes/@id', [CommandeControllerV1::class, 'supprimer']);
    Flight::route('POST /commandes',     [CommandeControllerV1::class, 'creer']);
}, [new DeprecationMiddleware()]);

Flight::group('/api/v2', function () {
    Flight::route('GET /commandes',      [CommandeControllerV2::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV2::class, 'lire']);
    Flight::route('PUT /commandes/@id',  [CommandeControllerV2::class, 'modifier']);
    Flight::route('POST /commandes',     [CommandeControllerV2::class, 'creer']);
});

Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        // page 404 HTML existante
        Flight::response()->status(404);
        Flight::render('errors/404');
    }
});