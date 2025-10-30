<?php

class Database{
    private $conn;

    public function __construct(array $config)
    {
        $databaseConnection = "mysql:host={$config['HOST']};dbname={$config['DATABASE']};charset=utf8mb4";

        try{
            $this -> conn = new PDO($databaseConnection, $config['USER'], $config['PASSWORD']);
            $this -> conn -> setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
            $this -> conn -> setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );
        }catch(PDOException $e){
            die('DB CONNECTION FAILED: ' . $e -> getMessage());
        }
    }

    public function getConnection () {
        return $this -> conn;
    }
}