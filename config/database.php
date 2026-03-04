<?php

class Database
{

    private $host = "127.0.0.1";
    private $dbname = "law_sms";
    private $username = "root";
    private $password = "";

    public function connect()
    {

        $pdo = new PDO(
            "mysql:host=$this->host;dbname=$this->dbname;charset=utf8mb4",
            $this->username,
            $this->password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;
    }
}
