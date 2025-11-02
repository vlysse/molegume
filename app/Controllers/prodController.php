<?php

namespace App\Controllers;

use App\Core\Renderer;
use App\Core\Router;
use App\Models\ProdModel;
use App\Models\Product\product;
use App\App;

class prodController
{
    private Renderer $renderer;
    private Router $router;
    public function __construct(Router $router, Renderer $renderer) {
        $this -> router = $router;
        $this -> renderer = $renderer;
        $this -> router -> get('products_index', '/products', $this);
        $this -> router -> get('products_browse', '/products/fruits', $this);
        $this -> router -> get('products_browse', '/products/herbs', $this);
        $this -> router -> get('products_browse', '/products/vegetables', $this);
        $this -> router -> get('products_browse', '/products/bredes', $this);
        $this -> router -> get('products_all', '/products/all', $this);
        $this -> renderer -> addPath('products', dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'products');
        $this -> renderer -> addPath('products-browse', dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'products');
    }

    public function index() {
        $this -> renderer -> render('@products/products',);
    }
    public function all() {
        $db = App::dbconnect();
        $prods = $db -> query ("SELECT * FROM products");
        $prods = $prods->fetchAll();
        echo json_encode($prods);
    }
    public function browse($queries = null) {
        if(!isset($queries['page'])) {
            $queries['page'] = 1;
        }
        if(!is_numeric($queries['page'])) {
            $this->renderer->render('404');
            exit();
        }
        if(is_string($queries['page'])){
            $numpage=intval($queries['page']);
            $page = $numpage;
        }else {
            $page = $queries['page'];
        }
        $prod_type = $this->getProdType();
        $prodModel = new ProdModel();
        if(isset($queries['sort_by'])){
            $sorts = ['default','A-Z','Z-A','low-high','high-low','new-old','old-new'];
            if(!in_array($queries['sort_by'], $sorts)){
                $this->renderer->render('404');
                exit();
            }
            $paginator = $prodModel::get($prod_type,$queries['sort_by']);
        }else{
            $paginator = $prodModel::get($prod_type);
        }
        $result = $paginator -> getData(20,$page);
        $data = $result->_data;
        /*if($paginator->_total < $result->_row_start) {
            $this->renderer->render('404');
            exit();
        }*/
        $products = [];
        if(!empty($data)) {
            foreach ($data as $prod) {
                $products[] = new Product($prod);
            }
        }
        $this -> renderer -> render('@products-browse/browse',['products'=>$products,'paginator'=>$paginator,'prodtype'=>$prod_type]);
    }

    public function getProdType(): string {
        $request = $_SERVER['REQUEST_URI'];
        $prod_type = ucfirst(explode('/',parse_url($request, PHP_URL_PATH))[2]);
        return $prod_type;
    }


}