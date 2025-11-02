<?php

namespace App\Core;

class Router
{
    public $routes;

    public function get($name, $uri, $controller) {
        $this -> routes[] = [
            'name' => $name,
            'uri' => $uri,
            'controller' => $controller,
            'method' => 'GET'
        ];
    }

    public function post($name, $uri, $controller) {
        $this -> routes[] = [
            'name' => $name,
            'uri' => $uri,
            'controller' => $controller,
            'method' => 'POST'
        ];
    }

    public function match($uri, $method) {
        foreach ($this -> routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === $method) {
                return $route;
            }
        }
        return false;
    }

}