<?php

namespace App\Http\Controllers;

use App\Models\Admin;

class AuthController extends Controller
{
    public function login(): void
    {
        $this->view('public/home', ['showLoginModal' => true], 'public');
    }

    public function authenticate(): void
    {
        $admin = Admin::findByUsername($_POST['username'] ?? '');

        if ($admin && (password_verify($_POST['password'] ?? '', $admin['password']) || ($_POST['password'] ?? '') === $admin['password'])) {
            $_SESSION['admin'] = $admin;
            $this->redirect('dashboard');
        }

        flash('Username atau password salah.', 'danger');
        $this->redirect('login');
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: ?page=home');
        exit;
    }
}
