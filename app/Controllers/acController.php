<?php

namespace App\Controllers;

use App\Core\Renderer;
use App\Core\Router;
use App\Models\AccountModel;
use App\Models\CartModel;


class acController
{

    private Router $router;
    private Renderer $renderer;

    public function __construct(Router $router, Renderer $renderer)
    {
        $this -> router = $router;
        $this -> renderer = $renderer;
        $this -> router -> get('account', '/account',$this);
        $this -> router -> get('index','/account/login', $this);
        $this -> router -> get('logout', '/logout', $this);
        $this -> router -> post('register','/account/register', $this);
        $this -> router -> post('pushRegister', '/account/push-register', $this);
        $this -> router -> post('login', '/account/login', $this);
        $this -> router -> post('checkPass', '/account/checkpass', $this);
        $this -> router -> post('changePass', '/account/changepass', $this);
        $this -> renderer -> addPath('login-register', dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'login-register');
        $this -> renderer -> addPath('account', dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'account');
    }

    public function index()
    {
        if(isset($_SESSION['username'])){
            header('Location: /account');
        }
        $this -> renderer -> render('@login-register/login-register');
    }

    public function register()
    {
        if (isset($_POST)) {
            $accountModel = new AccountModel();
            $data = [
                'username' => $_POST['fname'].' '.$_POST['lname'],
                'status' => ($accountModel -> checkEmail($_POST['email'])?"used":"un-used"),
            ];
            echo json_encode($data);
        }
    }
    public function pushRegister()
    {
        if (isset($_POST)) {
            $accountModel = new AccountModel();
            $id = $accountModel -> push_register($_POST['fname'], $_POST['lname'], $_POST['email'], $_POST['password']);
            if(!is_null($id)) {
                $data = [
                    'status' => 'registered',
                    'email' => $_POST['email'],
                ];
            } else {
                $data = [
                    'status' => 'error',
                    'email' => $_POST['email'],
                ];
            }
            echo json_encode($data);

        }
    }

    public function checkPass()
    {
        if (isset($_POST)) {
            $accountModel = new AccountModel();
            if($accountModel -> checkPassword($_SESSION['email'], $_POST['password']))
            {
                echo json_encode([true]);
            } else {
                echo json_encode([false]);
            };

        }
    }

    public function login()
    {
        $accountModel = new AccountModel();
        if (isset($_POST)) {
            $emailStatus = $accountModel->checkEmail($_POST['email']);
            if ($emailStatus) {
                $passwordStatus = $accountModel->checkPassword($_POST['email'],$_POST['password']);
                if ($passwordStatus) {
                    $accountModel->login($_POST['email']);
                } else {
                    $data = [
                        'status' => 'error',
                        'input' => 'password'
                    ];
                    echo json_encode($data);
                }
            } else {
                $data = [
                    'status' => 'error',
                    'input' => 'email'
                ];
                echo json_encode($data);
            }
        }
    }
    public function account()
    {
        if(!isset($_SESSION['username'])) {
            header('Location: /account/login');
        }
        $cartModel = new CartModel();
        $orders = [];
        if($cartModel -> getOrder($_SESSION['id'])) {
            foreach ($cartModel -> getOrder($_SESSION['id']) as $order) {
                $total = 0;
                foreach ($cartModel -> getOrderItems($order['order_id']) as $item) {
                    $total = $total + ($cartModel -> getProdInfo('prod_id')->getPrice() * $item['quantity']);
                }
                $order['total'] = $total;
                $orders[] = $order;
            }
        }
        $this -> renderer -> render('@account/account',['orders' => $orders]);
    }
    public function changePass()
    {
        if(isset($_POST)) {
            $accountModel = new AccountModel();
            if($accountModel -> changePass($_SESSION['id'], $_POST['password']) > 0) {
                echo json_encode([true]);
            } else {
                echo json_encode([false]);
            }
        }
    }
    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location:/account/login');
    }

}