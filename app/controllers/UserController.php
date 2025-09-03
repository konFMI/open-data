<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/db.php';

class UserController
{
    private $password_length = 6;
    private string $basePath;

    public function __construct(PDO $pdo = null, string $basePath = '')
    {
        $this->pdo = $pdo ?: ($GLOBALS['pdo'] ?? null);
        $this->basePath = rtrim($basePath, '/');
        if (!$this->pdo) {
            http_response_code(500);
            exit('DB connection not available.');
        }
        // стартирай сесия за CSRF/флаш (ако не е стартирана)
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function register()
    {
        $error = '';
        $old   = ['username' => '', 'email' => ''];


        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'], $token)) {
            $error = 'Invalid CSRF token.';
            return $this->render($error, $old);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim((string)($_POST['username'] ?? ''));
            $email    = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            if (empty($username) || empty($email) || empty($password)) {
                $error = 'All fields are required.';
                return $this->render($error, $old);
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Invalid email format.';
                return $this->render($error, $old);
            }

            if (mb_strlen($password, 'UTF-8') < $this->passwordLength) {
                $error = 'Password must be at least ' . $this->passwordLength . ' characters.';
                return $this->render($error, $old);
            }

            $userModel = new User($this->pdo);

            try {
                if ($userModel->exists($username, $email)) {
                    $error = 'Username or email already exists.';
                    return $this->render($error, $old);
                }

                if ($userModel->register($username, $email, $password)) {
                    header('Location: ' . $this->basePath . '/login');
                    exit;
                }

                $error = 'Registration failed. Please try again.';
                return $this->render($error, $old);
            } catch (Exception $e) {
                http_response_code(500);
                $error = 'Server error. Please try again later.';
                return $this->render($error, $old);
            }
        }

        $this->render($error, $old);
    }

    private function render(string $error, array $old): void
    {
        $csrf_token = $_SESSION['csrf_token'] ?? '';
        require __DIR__ . '/../views/register.php';
    }
}