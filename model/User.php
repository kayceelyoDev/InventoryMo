<?php

require_once __DIR__ . '/../database/database.php';

class User
{
    private $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';
        $database = new Database($config);
        $this->conn = $database->getConnection();
    }


    public function registerUser($email, $hashpassword, $username)
    {
        $query = "INSERT INTO user(email,password,username) VALUES (:email, :password,:username)";
        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ":email" => $email,
            ":password" => $hashpassword,
            ":username" => $username,
        ]);
    }

    public function loginUser($email)
    {
        $query = "SELECT * FROM user where email = :email";
        $stmt = $this->conn->prepare($query);

        $stmt->execute(
            [
                ":email" => $email,
            ]
        );
        $user = $stmt -> fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }
}