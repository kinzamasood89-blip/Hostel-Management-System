<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            redirect('dashboard/index');
        }

        $error = '';
        $loginValue = '';
        if ($this->isPost()) {
            Csrf::requireValid();
            $loginValue = trim((string)($_POST['login'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            if ($loginValue === '' || $password === '') {
                $error = 'Please enter both username/email and password.';
            } else {
                $user = Auth::verifyCredentials($loginValue, $password);
                if ($user) {
                    Auth::loginUser($user);
                    Flash::set('success', 'Welcome back, ' . $user['full_name'] . '.');
                    redirect('dashboard/index');
                } else {
                    $error = 'Invalid credentials or inactive account. Please try again.';
                }
            }
        }

        $this->render('auth/login', [
            'pageTitle' => 'Login',
            'error' => $error,
            'loginValue' => $loginValue,
        ], false);
    }

    public function logout(): void
    {
        if ($this->isPost()) {
            Csrf::requireValid();
        }
        Auth::logout();
        session_start();
        Flash::set('success', 'You have been logged out.');
        redirect('auth/login');
    }

    public function help(): void
    {
        Auth::requireLogin();
        $this->render('auth/help', [
            'pageTitle' => 'User Guide & Help',
        ]);
    }
}
