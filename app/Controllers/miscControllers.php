<?php

namespace App\Controllers;

use App\Core\Renderer;
use App\Core\Router;

class miscControllers
{
    private Router $router;
    private Renderer $renderer;

    public function __construct(Router $router, Renderer $renderer)
    {
        $this->router = $router;
        $this->renderer = $renderer;
        $this->router->get('about', '/about', $this);
        $this->router->get('contact', '/contact', $this);
        $this->renderer->addPath('contact', dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'contact');
        $this->renderer->addPath('about', dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'about');
    }

    public function about() {
        $this->renderer->render('@about/about');
    }

    public function contact() {
        $this->renderer->render('@contact/contact');
    }


}