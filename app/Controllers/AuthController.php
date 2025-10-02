<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        $this->view('auth/login');
    }

    public function login()
    {
        $email = $this->input('email');
        $password = $this->input('password');

        if (Auth::attempt($email, $password)) {
            flash('success', __('auth.login_success'));
            $this->redirect('/dashboard');
        } else {
            flash('error', __('auth.invalid_credentials'));
            $this->redirect('/login');
        }
    }

    public function showRegister()
    {
        $this->view('auth/register');
    }

    public function register()
    {
        $data = $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        // Check if email exists
        $userModel = new User();
        if ($userModel->findByEmail($data['email'])) {
            flash('error', __('validation.unique', ['field' => 'email']));
            $this->redirect('/register');
            return;
        }

        // Create user
        $userId = $userModel->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Auth::hashPassword($data['password']),
            'role' => 'buyer',
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        flash('success', __('auth.register_success'));
        $this->redirect('/login');
    }

    public function logout()
    {
        Auth::logout();
        flash('success', __('auth.logout_success'));
        $this->redirect('/');
    }
}
