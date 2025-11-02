<?php

namespace App\Controllers;

use App\Core\Renderer;
use App\Core\Router;
use App\Models\AdminModel;
use function PHPUnit\Framework\directoryExists;

class adminController
{
    private Renderer $renderer;
    private Router $router;

    public function __construct(Router $router, Renderer $renderer)
    {
        $this->router = $router;
        $this->renderer = $renderer;
        $this->router->get('admin_prodAdmin','/admin/products',$this);
        $this->router->get('admin_accAdmin','/admin/accounts',$this);
        $this->router->get('admin_getOneUser','/admin/accounts/one',$this);
        $this->router->get('admin_getOne','/admin/products/one',$this);
        $this->router->post('admin_createProd','/admin/products/create',$this);
        $this->router->post('admin_updateProd','/admin/products/update',$this);
        $this->router->post('admin_checkProd','/admin/products/check',$this);
        $this->router->post('admin_deleteProd','/admin/products/delete',$this);
        $this->router->post('admin_setRole','/admin/accounts/setrole',$this);
        $this->router->post('admin_deleteUser','/admin/accounts/delete',$this);
        $this->renderer->addPath('admin-product', dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'admin');
        $this->renderer->addPath('admin-account', dirname(__DIR__).DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'admin');
    }
    public function prodAdmin() {
        if(!isset($_SESSION['admin'])) {
            header('Location: /');
        }
        $adminModel = new AdminModel();
        $products = $adminModel -> getProduct();
        $this ->renderer->render('@admin-product/admin-product',['products'=>$products]);
    }

    public function accAdmin() {
        if(!isset($_SESSION['admin'])) {
            header('Location: /');
        }
        $adminModel = new AdminModel();
        $accounts = $adminModel -> getUsers();
        $this ->renderer->render('@admin-account/admin-account',['accounts'=>$accounts]);
    }
    public function getOne($querries)
    {
        $adminModel = new AdminModel();
        if(isset($querries['id'])) {
            $id = $querries['id'];
            $adminModel -> getOneProduct($id);
        } else {
            echo json_encode(["message"=>"no id found"]);
        }
    }

    public function createProd()
    {
        if(isset($_POST)) {
            if (isset($_FILES)) {
                $tmpName = $_FILES['image']['tmp_name'];
                $filename = $_FILES['image']['name'];
                $dir = dirname(dirname(__DIR__)).DIRECTORY_SEPARATOR.'public';
                $fileUploadDirectory = $dir.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'products'.DIRECTORY_SEPARATOR.$_POST['prodType'].DIRECTORY_SEPARATOR.$filename;
                move_uploaded_file($tmpName, $fileUploadDirectory);
                $image = str_replace($dir, '', $fileUploadDirectory);
                $adminModel = new AdminModel();
                $adminModel -> createProduct($_POST['prodName'], $_POST['prodType'], $_POST['price'], $_POST['prodUnit'], $_POST['quantity'],$image);
                header("Location:/admin/products");
            }
        }
    }

    public function updateProd()
    {
        if(isset($_POST)) {
            $adminModel = new AdminModel();
            $id = $_POST['id'];
            $name = $_POST['prodName'];
            $type = $_POST['prodType'];
            $price = $_POST['price'];
            $unit = $_POST['prodUnit'];
            $quantity = $_POST['quantity'];
            if($adminModel -> updateProduct($id, $name, $type, $price, $unit, $quantity) > 0) {
                header("Location:/admin/products");
            };
        }
    }

    public function checkProd()
    {
        if(isset($_POST['prodName'])) {
            $adminModel = new AdminModel();
            if($adminModel->checkIfExist($_POST['prodName']) > 0) {
                echo json_encode(["status"=>true]);
            } else {
                echo json_encode(["status"=>false]);
            }
        }
    }

    public function getOneUser($querries)
    {
        $adminModel = new AdminModel();
        if(isset($querries['id'])) {
            $id = $querries['id'];
            $adminModel -> getOneUser($id);
        } else {
            echo json_encode(["message"=>"no id found"]);
        }
    }

    public function setRole()
    {
        if (isset($_POST)) {
            $id = $_POST['id'];
            $role = $_POST['is_admin'];
            $adminModel = new AdminModel();
            if($adminModel -> setRole($id, $role) > 0) {
                header("Location:/admin/accounts");
            };
        }
    }

    public function deleteProd()
    {
        if(isset($_POST)){
            $id = $_POST['id'];
            $adminModel = new AdminModel();
            if($adminModel ->deleteProduct($id) > 0) {
                header("Location:/admin/products");
            }
        }
    }

    public function deleteUser()
    {
        if(isset($_POST)){
            $id = $_POST['id'];
            $adminModel = new AdminModel();
            if($adminModel -> delAcc($id) > 0) {
                if($_SESSION['id'] == $id) {
                    header('Location:/logout');
                } else {
                    header('Location:/admin/accounts');
                }
            }
        }
    }
}