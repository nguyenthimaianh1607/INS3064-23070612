<?php
declare(strict_types=1);

final class AuthController
{
    public function login(): void
    {
        render('auth/login', 'Sign in');
    }

    public function authenticate(): void
    {
        $identifier = trim(input($_POST, 'identifier'));
        $password = input($_POST, 'password');
        $remember = input($_POST, 'remember_me') === '1';
        $user = strlen($identifier) <= 100 && str_contains($identifier, '@')
            ? UserModel::findByEmail($identifier)
            : UserModel::findByUsername(mb_substr($identifier, 0, 101));
        if ($user === null || !validPassword($password) || !password_verify($password, $user['password'])) {
            render('auth/login', 'Sign in', [
                'identifier' => $identifier, 'remember' => $remember,
                'errors' => ['Enter a valid username or email and password.'],
            ], 422);
            return;
        }
        Auth::clearBrowserRememberMe();
        Auth::login($user);
        if ($remember) {
            Auth::rememberMe($user);
        }
        flash('success', 'You are signed in.');
        redirect('/products');
    }

    public function register(): void
    {
        render('auth/register', 'Create account');
    }

    public function store(): void
    {
        $username = trim(input($_POST, 'username'));
        $email = trim(input($_POST, 'email'));
        $password = input($_POST, 'password');
        $errors = [];
        if (!preg_match('/^[a-zA-Z0-9_.-]{1,50}$/D', $username)) {
            $errors[] = 'Use 1–50 letters, numbers, dots, underscores or hyphens in the username.';
        } elseif (UserModel::findByUsername($username)) {
            $errors[] = 'That username is already in use.';
        }
        if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address of up to 100 characters.';
        } elseif (UserModel::findByEmail($email)) {
            $errors[] = 'That email address is already in use.';
        }
        if (!validPassword($password)) {
            $errors[] = 'Use a password of at least 8 characters and at most 72 UTF-8 bytes.';
        }
        if ($password !== input($_POST, 'confirm_password')) {
            $errors[] = 'The passwords must match.';
        }
        if (!$errors) {
            try {
                UserModel::create($username, $email, password_hash($password, PASSWORD_DEFAULT));
                flash('success', 'Account created. You can sign in now.');
                redirect('/login');
            } catch (PDOException $exception) {
                if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                    throw $exception;
                }
                $errors[] = 'The username or email is already in use.';
            }
        }
        render('auth/register', 'Create account', compact('username', 'email', 'errors'), 422);
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}
