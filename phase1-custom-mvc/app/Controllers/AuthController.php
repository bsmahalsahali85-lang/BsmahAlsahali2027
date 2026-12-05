<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (is_logged_in()) {
            $this->redirect('/books');
        }

        $this->render('auth/login', [
            'pageTitle' => 'Sign In',
        ]);
        clear_old();
    }

    public function login(): void
    {
        $this->verifyCsrf();

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            set_old(['email' => $email]);
            flash('error', 'Email and password are required.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            set_old(['email' => $email]);
            flash('error', 'Invalid email or password.');
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];

        clear_old();
        flash('success', 'Welcome back, ' . $user['name'] . '!');
        $this->redirect('/books');
    }

    public function logout(): void
    {
        $this->verifyCsrf();

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();

        session_start();
        flash('success', 'You have been logged out.');
        $this->redirect('/books');
    }
}
