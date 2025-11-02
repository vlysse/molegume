<?php

namespace App\Controllers;

use App\Core\Renderer;
use App\Core\Router;

class homeController
{
    private Renderer $renderer;
    private Router $router;
    public function __construct(Router $router, Renderer $renderer) {
        $this -> router = $router;
        $this -> renderer = $renderer;
        $this -> router -> get('home', '/', $this);
        $this -> renderer -> addPath('home', dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'home');
    }

    public function home() {
        $this -> renderer -> render('@home/home');
    }

}