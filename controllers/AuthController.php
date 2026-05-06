<?php

namespace Controllers;

use Models\User;
use Config\Config;

class AuthController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    /**
     * Show login page
     */
    public function loginPage() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /my-php-app/dashboard');
            exit;
        }

        include 'views/auth/login.php';
    }

    /**
     * Handle login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /my-php-app/login');
            exit;
        }

        $email = htmlspecialchars($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        $errors = [];
        if (empty($email)) $errors[] = 'Email is required';
        if (empty($password)) $errors[] = 'Password is required';

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: /my-php-app/login');
            exit;
        }

        // Get user
        $user = $this->user->getByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['errors'] = ['Invalid email or password'];
            header('Location: /my-php-app/login');
            exit;
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        $_SESSION['success'] = 'Login successful!';
        header('Location: /my-php-app/dashboard');
        exit;
    }

    /**
     * Show register page
     */
    public function registerPage() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /my-php-app/dashboard');
            exit;
        }

        include 'views/auth/register.php';
    }

    /**
     * Handle registration
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /my-php-app/register');
            exit;
        }

        $first_name = htmlspecialchars($_POST['first_name'] ?? '');
        $last_name = htmlspecialchars($_POST['last_name'] ?? '');
        $email = htmlspecialchars($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $role = htmlspecialchars($_POST['role'] ?? 'student');

        // Validation
        $errors = [];
        if (empty($first_name)) $errors[] = 'First name is required';
        if (empty($last_name)) $errors[] = 'Last name is required';
        if (empty($email)) $errors[] = 'Email is required';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
        if (empty($password)) $errors[] = 'Password is required';
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters';
        if ($password !== $confirm_password) $errors[] = 'Passwords do not match';
        if ($this->user->emailExists($email)) $errors[] = 'Email already registered';

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: /my-php-app/register');
            exit;
        }

        // Register user
        $hashedPassword = password_hash($password, Config::PASSWORD_HASH_ALGO, ['cost' => Config::PASSWORD_HASH_COST]);

        $userData = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'password' => $hashedPassword,
            'role' => $role
        ];

        if ($this->user->register($userData)) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            header('Location: /my-php-app/login');
            exit;
        } else {
            $_SESSION['errors'] = ['Registration failed. Please try again.'];
            header('Location: /my-php-app/register');
            exit;
        }
    }

    /**
     * Handle logout
     */
    public function logout() {
        session_destroy();
        header('Location: /my-php-app/');
        exit;
    }

    /**
     * Change password
     */
    public function changePassword() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /my-php-app/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /my-php-app/profile');
            exit;
        }

        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        $user = $this->user->getById($_SESSION['user_id']);

        if (!password_verify($current_password, $user['password'])) {
            $_SESSION['errors'] = ['Current password is incorrect'];
            header('Location: /my-php-app/profile');
            exit;
        }

        if ($new_password !== $confirm_password) {
            $_SESSION['errors'] = ['New passwords do not match'];
            header('Location: /my-php-app/profile');
            exit;
        }

        $hashedPassword = password_hash($new_password, Config::PASSWORD_HASH_ALGO, ['cost' => Config::PASSWORD_HASH_COST]);

        if ($this->user->changePassword($_SESSION['user_id'], $hashedPassword)) {
            $_SESSION['success'] = 'Password changed successfully!';
        } else {
            $_SESSION['errors'] = ['Failed to change password'];
        }

        header('Location: /my-php-app/profile');
        exit;
    }
}
