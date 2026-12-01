<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class AuthController extends BaseController
{
    // Admin Login Page
    public function login()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('admin/login');
    }

    // Check Admin Login
    public function checkLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $db = Database::connect();

        $admin = $db->table('admins')
            ->where('username', $username)
            ->get()
            ->getRowArray();

        if ($admin && password_verify($password, $admin['password'])) {

            session()->set([
                'admin_id' => $admin['id'],
                'admin_username' => $admin['username'],
                'admin_logged_in' => true
            ]);

            return redirect()->to('/admin/dashboard');
        }

        return redirect()->back()
            ->with('error', 'Invalid Username or Password');
    }

    // Admin Logout
    public function logout()
    {
        session()->remove([
            'admin_id',
            'admin_username',
            'admin_logged_in'
        ]);

        return redirect()->to('/admin/login');
    }
}
