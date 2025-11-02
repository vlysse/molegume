<?php

namespace App\Controllers;

use App\App;
use App\Core\Renderer;
use App\Core\Router;
use App\Models\CartModel;
use function PHPUnit\Framework\isNull;

class cartController
{
    private Router $router;
    private Renderer $renderer;

    public function __construct(Router $router, Renderer $renderer)
    {
        $this -> router = $router;
        $this -> renderer = $renderer;
        $this -> router -> get('cart_getCart', '/cart/get', $this);
        $this -> router -> get('cart_checkout', '/cart/checkout', $this);
        $this -> router -> post('cart_order', '/cart/checkout', $this);
        $this -> router -> post('cart_pushCart', '/cart/push', $this);
        $this -> router -> post('cart_popCart', '/cart/pop', $this);
        $this -> router -> post('cart_removeCart', '/cart/delete', $this);
        $this -> renderer -> addPath('checkout',dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'cart');
        $this -> renderer -> addPath('ordered',dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'cart');
    }

    public function getCart()
    {
        $cartModel = new CartModel();
        $result = $cartModel -> get();
        if(!$result) {
            echo json_encode(null);
        } else {
            $data = [];
            foreach ($result as $row) {
                $data[] = $cartModel -> find($row['prod_id'],$row['quantity']);
            }
            echo json_encode($data);
        }
    }

    public function pushCart()
    {
        $cartModel = new CartModel();
        if(isset($_POST['product'])){
            $cartModel -> push();
        }
    }

    public function popCart()
    {
        $cartModel = new CartModel();
        if(isset($_POST['product'])){
            $cartModel -> pop();
        }
    }

    public function removeCart()
    {
        $cartModel = new CartModel();
        if(isset($_POST['product'])){
            $cartModel -> remove();
        }
    }
    public function checkout() {
        if(!$_SESSION['username']) {
            header("Location: /account/login");
        }
        $cartModel = new CartModel();
        $cart = $cartModel -> get();
        if(!$cart) {
            header("Location: /");
        }
        $products = [];
        foreach ($cart as $row) {
            $products[] = ['info' => $cartModel -> getProdInfo($row['prod_id']), 'quantity' => $row['quantity']];
        }
        $this->renderer->render('@checkout/checkout', ['products' => $products]);
    }

    public function order()
    {
        if(isset($_POST)) {
            $carModel = new CartModel();
            $carModel -> order($_POST['address'], $_POST['phone'], $_POST['payment']);
            $this -> renderer -> render('@ordered/ordered');
        }
    }



}