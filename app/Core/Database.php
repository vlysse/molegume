<?php

namespace App\Core;

use PDO;

class Database {
    /**
     * @param string $host
     * @param string $dbname
     * @param string $user
     * @param string $password
    */
    private string $host;
    private string $dbname;
    private string $username;

    private \PDO $connection;
    private ? string $password = null;

    public function __construct($host, $dbname, $username, $password = null) {
        $this->host = $host;
        $this->dbname = $dbname;
        $this->username = $username;
        $this->password = $password;
    }
    public function connect():PDO {
        try {
            if (is_null($this->password)){
                $this -> connection = new \PDO("mysql:host=".$this->host.";dbname=".$this->dbname, $this->username,'',[PDO::ATTR_EMULATE_PREPARES => false,PDO::ATTR_DEFAULT_FETCH_MODE=> PDO::FETCH_ASSOC]);
                return $this -> connection;
            }
            $this -> connection = new \PDO("mysql:host=".$this->host.";dbname=".$this->dbname, $this->username, $this->password,[PDO::ATTR_EMULATE_PREPARES => false,PDO::ATTR_DEFAULT_FETCH_MODE=> PDO::FETCH_ASSOC]);
            return $this -> connection;

        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

}