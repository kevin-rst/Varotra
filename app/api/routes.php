<?php

require_once __DIR__ . '/../utils/utils.php';

use Fight;
use app\api\v1\CommandeControllerV1;

// This wraps all routes in the group with the SecurityHeadersMiddleware

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
});