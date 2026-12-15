<?php

namespace App\config;

class Database
{
    private $host;
    private $db_user_name;
    private $db_user_pass;
    private $db_name;
    private $charset;

    public function __construct()
    {
        $this->host = $_ENV['HOST'];
        $this->db_user_name = $_ENV['DB_USER_NAME'];
        $this->db_user_pass = $_ENV['DB_USER_PASS'];
        $this->db_name = $_ENV['DB_NAME'];
        $this->charset = $_ENV['CHARSET'];

    }


    public function connect()
    {
        try {
            $mbd = new \PDO('mysql:host=' . $this->host . ';dbname=' . $this->db_name . ';charset=' . $this->charset, $this->db_user_name, $this->db_user_pass);
            $mbd->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            return $mbd;
        } catch (\Exception $e) {
            echo "Error al conectarse a BBDDss";
        }
    }

    public function preparation($query, $params, $isSelect = true)
    {
        try {
            $mbd = new \PDO('mysql:host=' . $this->host . ';dbname=' . $this->db_name . ';charset=' . $this->charset, $this->db_user_name, $this->db_user_pass);
            $stmt = $mbd->prepare($query);
            $stmt->execute($params);
            return $isSelect ? $stmt : $mbd;
        } catch (\Exception $e) {
            echo "Error al conectarse a BBDD";
        }
    }
}
