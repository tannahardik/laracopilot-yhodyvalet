<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    private $adminCredentials = [
        [
            'email' => 'admin@innovatech.com',
            'password' => 'admin123',
            'name' => 'System Administrator',
            'role' => 'Super Admin'
        ],
        [
            'email' => 'manager@innovatech.com',
            'password' => 'manager123',
            'name' => 'Project Manager',
            'role' => 'Manager'
        ],
        [
            'email' => 'supervisor@innovatech.com',
            'password' => 'supervisor123',
            'name' => 'Team Supervisor',
            'role' => 'Supervisor'
        ]
    ];

    public function showLogin()
    {
        if (Session::get('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', [
            'credentials' => $this->adminCredentials
        ]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($this->adminCredentials as $admin) {
            if ($admin['email'] === $email && $admin['password'] === $password) {
                Session::put('admin_logged_in', true);
                Session::put('admin_user', $admin);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['Invalid credentials']);
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('admin.login');
    }
}