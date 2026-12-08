<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;

class HomeController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function index() 
    {
        $this->app->render('index');
    }

    public function utilisateur() 
    {
        $this->app->render('utilisateur/index');
    }

    public function admin() 
    {
        $this->app->render('admin/index');
    }
}