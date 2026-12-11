<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;

class ErrorController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function unauthorized() 
    {
        $this->app->response()->status(401);
        $this->app->render('errors/401');
    }

    public function forbidden() 
    {
        $this->app->response()->status(403);
        $this->app->render('errors/403');
    }   

    public function notFound() 
    {
        $this->app->response()->status(404);
        $this->app->render('errors/404');
    }
}