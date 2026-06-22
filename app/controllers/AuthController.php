<?php

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH  . '/models/UserModel.php';

/**
 * AuthController — Login & Logout
 * Kompatibel: PHP 7.3+
 */
class AuthController extends BaseController
{
    /** @var UserModel */
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /** GET /login */
    public function loginForm()
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('dashboard');
        }
        $this->render('auth/login', [], 'auth');
    }

    /** POST /login */
    public function login()
    {
        $email    = $this->post('email', '');
        $password = $this->post('password', '');

        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id'   => $user['id'],
                'name' => $user['name'],
                'role' => $user['role'],
            ];
            $this->setFlash('success', 'Selamat datang, ' . $user['name'] . '!');
            $this->redirect('dashboard');
        }

        $this->setFlash('error', 'Email atau password salah.');
        $this->redirect('login');
    }

    /** GET /logout */
    public function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        $this->redirect('login');
    }
}
