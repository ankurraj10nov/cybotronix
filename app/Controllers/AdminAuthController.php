<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AdminAuthController extends Controller
{
    public function loginForm(): void
    {
        if (!empty($_SESSION['admin_id'])) {
            header('Location: ' . BASE_URL . '/admin/dashboard');
            return;
        }
        $this->view->render('admin/login', [
            'title' => 'Admin Login | Cybotronix',
        ], 'admin');
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_id'] = (int)$user['id'];
            $_SESSION['admin_name'] = $user['name'];
            header('Location: ' . BASE_URL . '/admin/dashboard');
            return;
        }
        $this->view->render('admin/login', [
            'title' => 'Admin Login | Cybotronix',
            'error' => 'Invalid credentials',
        ], 'admin');
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        header('Location: ' . BASE_URL . '/admin');
    }
}
