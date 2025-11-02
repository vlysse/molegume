<?php

namespace App\Models;

use App\App;

class AccountModel
{
    public function checkEmail($email): bool
    {
        $db = App::dbconnect();
        $query = "SELECT email FROM users WHERE email = " . $db->quote($email);
        $result = $db -> prepare($query);
        $result -> execute();
        if ($result -> rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function checkPassword(string $email, string $password): bool
    {
        $db = App::dbconnect();
        $query = "SELECT email, password FROM users WHERE email = " . $db-> quote ($email). " AND password = " . $db -> quote($password);
        $result = $db -> prepare($query);
        $result -> execute();
        if ($result -> rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function push_register($fname, $lname, $email, $password)
    {
        $db = App::dbconnect();
        $query = "INSERT INTO users (fname, lname, email, password)
                  VALUES (:fname, :lname, :email, :password)";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':fname', $fname);
        $stmt->bindParam(':lname', $lname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        return $db->lastInsertId();

    }
    public function login($email)
    {
        $db = App::dbconnect();
        $query = "SELECT * FROM users WHERE email = " . $db-> quote ($email);
        $result = $db -> prepare($query);
        $result -> execute();
        $account = $result->fetch(\PDO::FETCH_ASSOC);
        $_SESSION['username'] = $account['fname'].' '.$account['lname'];
        $_SESSION['id'] = $account['user_id'];
        $_SESSION['email'] = $account['email'];
        if(boolval($account['admin']) === true){
            $_SESSION['admin'] = true;
        }
        echo json_encode($account);
    }

    public function changePass($id, $newPass)
    {
        $db = App::dbconnect();
        $query = "UPDATE users SET password = :newPass WHERE user_id = :id";
        $stmt = $db->prepare($query);
        $stmt -> execute(['newPass' => $newPass, 'id' => $id]);
        return $stmt->rowCount();
    }
}