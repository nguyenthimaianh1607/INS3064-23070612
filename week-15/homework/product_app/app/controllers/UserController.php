<?php

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function showProfile(): void
    {
        Auth::requireLogin();
        $user = $this->userModel->findById((int) $_SESSION['user_id']);
        Security::render('user/profile', [
            'pageTitle'      => 'Account Settings',
            'user'           => $user,
            'profileErrors'  => [],
            'passwordErrors' => [],
        ]);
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
        Security::render('user/profile', [
            'pageTitle'      => 'Account Settings',
            'user'           => $user,
            'profileErrors'  => $profileErrors,
            'passwordErrors' => [],
        ]);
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
        $passwordErrors  = [];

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

        Security::render('user/profile', [
            'pageTitle'      => 'Account Settings',
            'user'           => $user,
            'profileErrors'  => [],
            'passwordErrors' => $passwordErrors,
        ]);
    }
}
