<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;

class VisiteurController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function index() 
    {
        init_session();
        $_SESSION['user']['role'] = 'visiteur';
        
        $this->app->render($_SESSION['user']['role'] . '/index');
    }
}