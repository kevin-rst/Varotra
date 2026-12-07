<?php

namespace app\controllers;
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
}