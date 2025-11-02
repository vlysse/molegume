<?php

namespace App\Models;

use App\App;
use App\Models\Product\product;

class CartModel
{
    public function get()
    {
        $db = App::dbconnect();
        $query = "SELECT * FROM cart WHERE user_id = ".$_SESSION['id'];
        $result = $db->query($query);
        if($result -> rowCount() > 0) {
            $result = $result -> fetchAll();
            return $result;
        } else {
            return false;
        }
    }

    public function find($prod_id,$quantity)
    {
        $db = App::dbconnect();
        $query = "SELECT * FROM products WHERE prod_id=".$prod_id;
        $result = $db->query($query);
        $result = $result -> fetch();
        $result['userquantity'] = $quantity;
        return $result;
    }

    public function push()
    {
        $db = App::dbconnect();
        $query = "SELECT * FROM products WHERE prod_name='".$_POST['product']."'";
        $result = $db->query($query);
        if($result -> rowCount() > 0) {
            $data = $result -> fetch();
            $prod_id = $data['prod_id'];
            $max = $data['quantity'];
            $user_id = $_SESSION['id'];
            $query = "SELECT * FROM cart WHERE prod_id='".$prod_id."' AND user_id='".$user_id."'";
            $result = $db->query($query);
            if($result -> rowCount() == 0) {
                if(1 <= intval($max)) {
                    $query = "INSERT INTO cart(user_id, prod_id, quantity) VALUES (:user_id, :prod_id, 1)";
                    $exec = $db->prepare($query);
                    $exec->bindParam(':user_id', $user_id);
                    $exec->bindParam(':prod_id', $prod_id);
                    $exec->execute();
                    echo json_encode($db->lastInsertId());
                } else {
                    echo json_encode(['message'=>'max']);
                }
            } else {
                $userquantity = $result->fetch()['quantity'];
                if(intval($userquantity) + 1 <= intval($max)) {
                    $query = "UPDATE cart SET quantity = quantity + 1 WHERE prod_id='".$prod_id."' AND user_id='".$user_id."'";
                    $exec = $db->prepare($query);
                    $exec->execute();
                    $affected = $exec -> rowCount();
                    echo(json_encode(['affectedRows'=>$affected]));
                } else {
                    echo json_encode(['message'=>'max']);
                }
            }
        }
    }

    public function pop()
    {
        $db = App::dbconnect();
        $user_id = $_SESSION['id'];
        $query = "SELECT * FROM products WHERE prod_name='".$_POST['product']."'";
        $result = $db->query($query);
        $result = $result -> fetch();
        $cartQuery = "SELECT * FROM cart WHERE prod_id=".$result['prod_id']." AND user_id=".$user_id;
        $cartResult = $db->query($cartQuery);
        $cartResult = $cartResult -> fetch();
        if($cartResult['quantity'] - 1 == 0) {
            $query =  "DELETE FROM cart WHERE user_id =".$user_id." AND prod_id=".$result['prod_id'];
            $affected = $db->query($query)->rowCount();
            echo json_encode(['affectedRows'=>$affected]);
        } else {
            $query = "UPDATE cart set quantity = quantity - 1 WHERE user_id =".$user_id." AND prod_id=".$result['prod_id'];
            $affected = $db->query($query)->rowCount();
            echo json_encode(['affectedRows'=>$affected]);
        }
    }

    public function remove()
    {
        $db = App::dbconnect();
        $query = "SELECT * FROM products WHERE prod_name='".$_POST['product']."'";
        $result = $db->query($query);
        $prod_id = $result->fetch()['prod_id'];
        $user_id = $_SESSION['id'];
        $cartQuery = "DELETE FROM cart WHERE user_id =".$user_id." AND prod_id=".$prod_id;
        $cartResult = $db->query($cartQuery);
        echo json_encode(['affectedRows' => $cartResult->rowCount()]);

    }

    public function getProdInfo($id)
    {
        $db = App::dbconnect();
        $query = "SELECT * FROM products WHERE prod_id=".$id;
        $result = $db->query($query);
        $result = $result -> fetch();
        return new product($result);
    }

    public function order($address, $phone, $payement)
    {
        $db = App::dbconnect();
        $query = "SELECT * FROM cart WHERE user_id=".$_SESSION['id'];
        $result = $db->query($query);
        $cart = $result -> fetchAll();
        $orderQ = "INSERT INTO customer_order(address, phone, payment, user_id) VALUES (:address, :phone, :payement, :user_id)";
        $result = $db -> prepare($orderQ);
        $result -> execute(['address'=>$address, 'phone'=>$phone,'payement'=>$payement, 'user_id'=>$_SESSION['id']]);
        $orderID = $db -> lastInsertId();
        foreach ($cart as $row) {
            $ordItm = "INSERT INTO order_items(order_id, prod_id, quantity) VALUES (:order_id, :prod_id, :quantity)";
            $result = $db -> prepare($ordItm);
            $result -> execute(['order_id'=>$orderID, 'prod_id'=>$row['prod_id'], 'quantity'=>$row['quantity']]);
        }
        $clean = "DELETE FROM cart WHERE user_id =".$_SESSION['id'];
        $db->exec($clean);
    }

    public function getOrder($id)
    {
        $db = App::dbconnect();
        $query = "SELECT * FROM customer_order WHERE user_id=".$id;
        $result = $db->query($query);
        if($result -> rowCount() == 0) {
            return false;
        } else {
            return $result -> fetchAll();
        }
    }

    public function getOrderItems($id)
    {
        $db = App::dbconnect();
        $query = "SELECT * FROM order_items WHERE order_id=".$id;
        $result = $db->query($query);
        return $result->fetchAll();
    }
}