<?php

namespace App;
use App\Core\Router;
use App\Core\Renderer;
use App\Core\Database;

class App
{
    private array $controllers = [];
    public Router $router;
    private Renderer $renderer;

    private array $dbconfig;

    private static ? \PDO $db;

    public function __construct(array $controllers, array $dbconfig)
    {
        $this -> renderer = new Renderer();
        $this -> renderer -> addPath(__DIR__.DIRECTORY_SEPARATOR.'Views');
        $this -> router = new Router();
        foreach ($controllers as $controller) {
            $this -> controllers[] = new $controller($this -> router, $this -> renderer);
        }
        $this -> dbconfig = $dbconfig;
        $database = new Database($this -> dbconfig['host'], $this -> dbconfig['dbname'], $this -> dbconfig['user'], $this -> dbconfig['password']);
        static::$db = $database->connect();
    }
    public function run(string $request, $method) {
        $uri = parse_url($request, PHP_URL_PATH);
        $route = $this -> router ->match($uri, $method);
        if ($route) {
            http_response_code(200);
            if (!is_null(parse_url($request, PHP_URL_QUERY))) {
                parse_str(parse_url($request, PHP_URL_QUERY),$queries);
                call_user_func_array([$route['controller'], $this->mtdName($route['name'])],[$queries]);
            } else {
                call_user_func([$route['controller'], $this->mtdName($route['name'])]);
            }
            static::$db = null;
        } else {
            http_response_code(404);
            $this -> renderer -> render('404');
            static::$db = null;
            exit();
        }

    }
    private function mtdName($name)
    {
        if(str_contains($name, '_')) {
            return substr($name, strpos($name, '_') + 1);
        }
        return $name;

    }
    public static function dbconnect() {
        return static::$db;
    }
}