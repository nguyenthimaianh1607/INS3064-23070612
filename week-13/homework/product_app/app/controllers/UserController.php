<?php
declare(strict_types=1);

final class UserController
{
    public function profile(): void
    {
        render('user/profile', 'My profile');
    }

    public function updateEmail(): void
    {
        $user = Auth::user();
        $email = trim(input($_POST, 'email'));
        $errors = [];
        if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address of up to 100 characters.';
        } else {
            try {
                UserModel::updateEmail((int) $user['id'], $email);
                flash('success', 'Email address updated.');
                redirect('/profile');
            } catch (PDOException $exception) {
                if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                    throw $exception;
                }
                $errors[] = 'That email address is already in use.';
            }
        }
        render('user/profile', 'My profile', compact('email', 'errors'), 422);
    }

    public function changePassword(): void
    {
        render('user/change-password', 'Change password');
    }

    public function updatePassword(): void
    {
        $user = Auth::user();
        $current = input($_POST, 'current_password');
        $password = input($_POST, 'new_password');
        $errors = [];
        if (!validPassword($current) || !password_verify($current, $user['password'])) {
            $errors[] = 'The current password is incorrect.';
        }
        if (!validPassword($password)) {
            $errors[] = 'Use a password of at least 8 characters and at most 72 UTF-8 bytes.';
        }
        if ($password !== input($_POST, 'confirm_password')) {
            $errors[] = 'The new passwords must match.';
        }
        if (!$errors) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            if (UserModel::updatePassword((int) $user['id'], $user['password'], $newHash)) {
                Auth::forgetRememberCookie();
                $user['password'] = $newHash;
                $user['remember_token'] = null;
                $user['remember_expires_at'] = null;
                Auth::login($user);
                flash('success', 'Password changed.');
                redirect('/profile');
            }
            $errors[] = 'Your password changed in another request. Sign in again and retry.';
        }
        render('user/change-password', 'Change password', compact('errors'), 422);
    }
}
