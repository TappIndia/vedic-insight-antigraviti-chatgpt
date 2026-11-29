<?php

namespace App\Controllers;

use App\Libraries\AuthService;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login()
    {
        if ($this->authService->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if (!$this->authService->attemptLogin($email, $password)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email or password, or your account is inactive.');
        }

        return redirect()->to('/dashboard')
            ->with('success', 'Welcome back!');
    }

    public function logout()
    {
        $this->authService->logout();

        return redirect()->to('/login')
            ->with('success', 'You have been logged out successfully.');
    }
}