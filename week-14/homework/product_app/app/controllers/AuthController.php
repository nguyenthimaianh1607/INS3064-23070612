<?php

class AuthController
{
    private Auth $auth;
    private User $userModel;

    public function __construct()
    {
        $this->auth = new Auth();
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            header('Location: ' . Security::url('/products'));
            exit;
        }

        $pageTitle = 'Sign In';
        $errors = [];
        $email = '';
        require dirname(__DIR__) . '/views/auth/login.php';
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

        $pageTitle = 'Sign In';
        require dirname(__DIR__) . '/views/auth/login.php';
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            header('Location: ' . Security::url('/products'));
            exit;
        }

        $pageTitle = 'Create Account';
        $errors = [];
        $fullName = '';
        $email = '';
        require dirname(__DIR__) . '/views/auth/register.php';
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

        $pageTitle = 'Create Account';
        require dirname(__DIR__) . '/views/auth/register.php';
    }

    public function logout(): void
    {
        Csrf::verifyOrAbort();
        $this->auth->logout();
        $_SESSION['flash_success'] = 'You have been signed out safely.';
        header('Location: ' . Security::url('/login'));
        exit;
    }

    public function showProfile(): void
    {
        Auth::requireLogin();
        $user = $this->userModel->findById((int) $_SESSION['user_id']);
        $pageTitle = 'Account Settings';
        $profileErrors = [];
        $passwordErrors = [];
        require dirname(__DIR__) . '/views/auth/profile.php';
    }

    public function updateProfile(): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $userId = (int) $_SESSION['user_id'];
        $user = $this->userModel->findById($userId);

        $fullName = trim($_POST['full_name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $profileErrors = [];
        $passwordErrors = [];

        if (mb_strlen($fullName) < 2) {
            $profileErrors['full_name'] = 'Full name must be at least 2 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $profileErrors['email'] = 'Please enter a valid email address.';
        } else {
            $existing = $this->userModel->findByEmail($email);
            if ($existing && (int) $existing['id'] !== $userId) {
                $profileErrors['email'] = 'That email address is already in use.';
            }
        }

        if (empty($profileErrors)) {
            $this->userModel->updateProfile($userId, $fullName, $email);
            $_SESSION['user_name']  = $fullName;
            $_SESSION['user_email'] = $email;
            $_SESSION['flash_success'] = 'Profile updated successfully.';
            header('Location: ' . Security::url('/profile'));
            exit;
        }

        $user['full_name'] = $fullName;
        $user['email'] = $email;
        $pageTitle = 'Account Settings';
        require dirname(__DIR__) . '/views/auth/profile.php';
    }

    public function changePassword(): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $userId = (int) $_SESSION['user_id'];
        $user = $this->userModel->findById($userId);

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $profileErrors = [];
        $passwordErrors = [];

        if (!password_verify($currentPassword, $user['password_hash'])) {
            $passwordErrors['current_password'] = 'Current password is incorrect.';
        }
        if (strlen($newPassword) < 8) {
            $passwordErrors['new_password'] = 'New password must be at least 8 characters.';
        }
        if ($confirmPassword !== $newPassword) {
            $passwordErrors['confirm_password'] = 'New password confirmation does not match.';
        }

        if (empty($passwordErrors)) {
            $this->userModel->updatePassword($userId, $newPassword);
            session_regenerate_id(true);
            Csrf::regenerate();
            $_SESSION['flash_success'] = 'Password changed successfully.';
            header('Location: ' . Security::url('/profile'));
            exit;
        }

        $pageTitle = 'Account Settings';
        require dirname(__DIR__) . '/views/auth/profile.php';
    }
}
