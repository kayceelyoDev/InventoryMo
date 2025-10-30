<?php

require_once __DIR__ . '/../model/User.php';

class AuthController
{
    private $model;

    public function __construct()
    {
        $this->model = new User();
    }

    public function addUser($email, $password, $username)
    {
        $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
        $username = htmlspecialchars(trim($username));
        $password = trim($password);
        $user = $this->model -> loginUser($email);

        // Email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Please enter a valid email'];
        }

        // Password validation
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Password should have at least 8 characters'];
        }

        // Check if email exists
        if ($user) {
            return ['success' => false, 'message' => 'This email is already in use'];
        }


        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $this->model->registerUser($email, $hashedPassword, $username);
        $newUser = $this->model->loginUser($email); // get newly registered user


        session_start();
        $_SESSION['user'] = [
            'id' => $newUser['user_id'],
            'email' => $newUser['email'],
            'username' => $newUser['username'],
        ];

        header('Location: /inventory/views/dashboard/dashboard.php');
        exit;
    }



    public function loginUser($email, $password)
    {
        $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
        $password = trim($password);

        $user = $this->model->loginUser($email);

        if (!$user) {
            return ['success' => false, 'message' => 'Email not found'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Incorrect password'];
        }

        session_start();

        $_SESSION['user'] = [
            'id' => $user['user_id'],
            'email' => $user['email'],
            'username' => $user['username'],
        ];

        header('location: /inventory/views/dashboard/dashboard.php');

        exit;
    }

}