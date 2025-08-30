<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/db.php';

class UserController
{
    private $password_length = 6;

    public function register()
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            if (empty($username) || empty($email) || empty($password)) {
                $error = 'All fields are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Invalid email format.';
            } elseif (strlen($password) < $this->password_length) {
                $error = 'Password must be at least ' . $this->password_length . ' characters.';
            } else {
                $userModel = new User($GLOBALS['pdo']);
                if ($userModel->exists($username, $email)) {
                    $error = 'Username or email already exists.';
                } else {
                    if ($userModel->register($username, $email, $password)) {
                        header('Location: /login');
                        exit;
                    } else {
                        $error = 'Registration failed. Please try again.';
                    }
                }
            }
        }

        require __DIR__ . '/../views/register.php';
    }
}