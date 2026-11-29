<?php

namespace App\Controllers;

use App\Libraries\AuthService;
use CodeIgniter\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $auth = new AuthService();

        $user = $auth->currentUser();

        if (!$user) {
            $auth->logout();

            return redirect()->to('/login')
                ->with('error', 'Please log in to continue.');
        }

        $data = [
            'user' => $user,
            'role' => $auth->currentRole(),
        ];

        return view('dashboard/index', $data);
    }
}