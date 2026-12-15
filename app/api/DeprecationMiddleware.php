<?php

namespace app\api;
use Flight;

class DeprecationMiddleware
{
    public function before()
    {
        $r = Flight::response();
        $r->header('Deprecation', 'true');
        $r->header('Sunset', 'Wed, 30 Jun 2027 23:59:59 GMT');
        $r->header('Link', '</api/v2>; rel="successor-version"');
    }
}