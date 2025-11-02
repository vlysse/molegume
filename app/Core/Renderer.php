<?php

namespace App\Core;

class Renderer
{
    private const string DEFAULT = '__MAIN';
    public array $path = [];

    public function addPath(string $name, ?string $path = null): void
    {
        if (is_null($path)) {
            $this -> path[self::DEFAULT]= $name;
        } else {
            $this -> path[$name] = $path;
        }
    }

    private function hasName(string $view): bool
    {
        return $view[0] === '@';
    }

    private function getName(string $view): string
    {
        return substr($view, 1, strpos($view, '/') - 1);
    }

    private function replaceName(string $view): string
    {
        $name = $this -> getName($view);
        return str_replace('@'.$name, $this->path[$name], $view);
    }

    public function render(string $view, array $params = []) {
        if ($this -> hasName($view)) {
            $path = $this ->path[$this->getName($view)].DIRECTORY_SEPARATOR.$this->getName($view).'.php';
        } else {
            $path = $this->path[self::DEFAULT].DIRECTORY_SEPARATOR.$view.'.php';
        }
        $renderer = $this;
        require $path;
    }

}