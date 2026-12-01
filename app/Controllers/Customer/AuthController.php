<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use Config\Database;

class AuthController extends BaseController
{
    // Registration Page
    public function register()
    {
        return view('customer/register');
    }

    // Save Registration
    public function saveRegister()
    {
        $db = Database::connect();

        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'email'     => $this->request->getPost('email'),
            'phone'     => $this->request->getPost('phone'),
            'password'  => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            )
        ];

        $db->table('customers')->insert($data);

        return redirect()->to('/customer/login')
            ->with('success', 'Registration Successful! Please Login.');
    }

    // Login Page
    public function login()
    {
        return view('customer/login');
    }

    // Check Login Details
    public function checkLogin()
    {
        $db = Database::connect();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $customer = $db->table('customers')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if ($customer && password_verify($password, $customer['password'])) {

            session()->set([
                'customer_id'        => $customer['id'],
                'customer_name'      => $customer['full_name'],
                'customer_photo'     => $customer['profile_photo'] ?? null,
                'customer_logged_in' => true
            ]);

            return redirect()->to('/customer/dashboard');
        }

        return redirect()->back()
            ->with('error', 'Invalid Email or Password');
    }

    // Customer Dashboard
    public function dashboard()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        return view('customer/dashboard');
    }

    // Logout
    public function logout()
    {
        session()->remove([
            'customer_id',
            'customer_name',
            'customer_photo',
            'customer_logged_in'
        ]);

        return redirect()->to('/customer/login');
    }
}
