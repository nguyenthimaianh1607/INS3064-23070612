<?php

class AuthController
{
    private Auth $auth;
    private UserModel $userModel;

    public function __construct()
    {
        $this->auth = new Auth();
        $this->userModel = new UserModel();
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            header('Location: ' . Security::url('/products'));
            exit;
        }

        Security::render('auth/login', [
            'pageTitle' => 'Sign In',
            'errors'    => [],
            'email'     => '',
        ]);
    }

    public function login(): void
    {
        Csrf::verifyOrAbort();

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = !empty($_POST['remember']);
        $errors   = [];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if ($password === '') {
            $errors['password'] = 'Password is required.';
        }

        if (empty($errors)) {
            $result = $this->auth->attemptLogin($email, $password, $remember);
            if ($result['ok']) {
                $_SESSION['flash_success'] = 'Welcome back, ' . $_SESSION['user_name'] . '!';
                header('Location: ' . Security::url('/products'));
                exit;
            }
            $errors['general'] = $result['error'];
        }

        Security::render('auth/login', [
            'pageTitle' => 'Sign In',
            'errors'    => $errors,
            'email'     => $email,
        ]);
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            header('Location: ' . Security::url('/products'));
            exit;
        }

        Security::render('auth/register', [
            'pageTitle' => 'Create Account',
            'errors'    => [],
            'fullName'  => '',
            'email'     => '',
        ]);
    }

    public function register(): void
    {
        Csrf::verifyOrAbort();

        $fullName        = trim($_POST['full_name'] ?? '');
        $email           = trim($_POST['email'] ?? '');
        $password        = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $errors          = [];

        if (mb_strlen($fullName) < 2) {
            $errors['full_name'] = 'Full name must be at least 2 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please provide a valid email address.';
        } elseif ($this->userModel->findByEmail($email)) {
            $errors['email'] = 'An account with this email already exists.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if ($confirmPassword !== $password) {
            $errors['confirm_password'] = 'Password confirmation does not match.';
        }

        if (empty($errors)) {
            $this->userModel->create($fullName, $email, $password);
            $_SESSION['flash_success'] = 'Account created successfully. Please sign in.';
            header('Location: ' . Security::url('/login'));
            exit;
        }

        Security::render('auth/register', [
            'pageTitle' => 'Create Account',
            'errors'    => $errors,
            'fullName'  => $fullName,
            'email'     => $email,
        ]);
    }

    public function logout(): void
    {
        Csrf::verifyOrAbort();
        $this->auth->logout();
        $_SESSION['flash_success'] = 'You have been signed out safely.';
        header('Location: ' . Security::url('/login'));
        exit;
    }
}
