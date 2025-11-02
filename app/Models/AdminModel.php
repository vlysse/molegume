<?php

namespace App\Models;

use App\App;
use App\Models\Product\Product;
class AdminModel
{
    public function getProduct()
    {
        $db = App::dbconnect();
        $query = $db->query("SELECT * FROM products");
        $query_result = $query->fetchAll();
        $products = [];
        foreach ($query_result as $product) {
            $products[] = new Product($product);
        }
        return $products;
    }

    public function getOneProduct($id)
    {
     $db = App::dbconnect();
     $query = $db->prepare("SELECT * FROM products WHERE prod_id = :id");
     $query->execute(['id' => $id]);
     $result = $query->fetch();
     $product = new Product($result);
     echo json_encode(['id'=>$id,'name'=>$product->getName(), 'type'=>$product->getProdType(), 'price'=>$product->getPrice(), 'unit'=>$product->getUnit(), 'quantity'=>$product->getQuantity()]);
    }
    public function getUsers()
    {
        $db = App::dbconnect();
        $query = $db->query("SELECT * FROM users");
        $users = $query->fetchAll();
        return $users;
    }

    public function createProduct($name, $type, $price, $unit, $quantity, $image)
    {
        $db = App::dbconnect();
        $query = $db->prepare("INSERT INTO products (prod_name, prod_type, prod_unit, price, quantity, image) VALUES (:name, :type, :unit, :price, :quantity, :image)");
        $query->execute(['name'=>$name,'type'=>$type, 'price'=>$price, 'unit'=>$unit, 'quantity'=>$quantity, 'image'=>$image]);
    }

    public function updateProduct($id, $name, $type, $price, $unit, $quantity) {
        $db = App::dbconnect();
        $query = $db->prepare("UPDATE products SET prod_name = :name, prod_type = :type, prod_unit = :unit, price = :price, quantity = :quantity WHERE prod_id = :id");
        $query -> execute(['name'=>$name, 'type'=>$type, 'price'=>$price, 'unit'=>$unit, 'quantity'=>$quantity, 'id'=>$id]);
        return $query -> rowCount();
    }

    public function deleteProduct($id)
    {
        $db = App::dbconnect();
        $query = $db->prepare("DELETE FROM products WHERE prod_id = :id");
        $query->execute(['id' => $id]);
        return $query -> rowCount();
    }

    public function checkIfExist($name)
    {
        $db = App::dbconnect();
        $query = $db->prepare("SELECT * FROM products WHERE prod_name = :name");
        $query->execute(['name' => $name]);
        $result = $query->rowCount();
        return $result;
    }

    public function getOneUser($id)
    {
        $db = App::dbconnect();
        $query = $db->prepare("SELECT * FROM users WHERE user_id = :id");
        $query->execute(['id' => $id]);
        $user = $query->fetch();
        echo json_encode($user);
    }

    public function setRole($id, $role)
    {
        $db = App::dbconnect();
        $query = $db->prepare("UPDATE users set admin = :admin WHERE user_id = :id");
        $query->execute(['id' => $id, 'admin' => $role]);
        return $query->rowCount();
    }

    public function delAcc($id)
    {
        $db = App::dbconnect();
        $query = $db->prepare("DELETE FROM users WHERE user_id = :id");
        $query->execute(['id' => $id]);
        return $query->rowCount();
    }

}