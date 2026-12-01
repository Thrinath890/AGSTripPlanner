<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use Config\Database;

class ProfileController extends BaseController
{
    // Display Customer Profile
    public function index()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $db = Database::connect();

        $customer = $db->table('customers')
            ->where('id', session()->get('customer_id'))
            ->get()
            ->getRowArray();

        if (!$customer) {
            return redirect()->to('/customer/logout');
        }

        return view('customer/profile', [
            'customer' => $customer
        ]);
    }

    // Upload Profile Photo
    public function uploadPhoto()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $file = $this->request->getFile('profile_photo');

        if (!$file || !$file->isValid()) {
            return redirect()->back()
                ->with('error', 'Please select a valid photo.');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()
                ->with('error', 'Photo size must be below 2 MB.');
        }

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!in_array($file->getMimeType(), $allowedTypes, true)) {
            return redirect()->back()
                ->with('error', 'Only JPG, PNG and WEBP photos are allowed.');
        }

        $uploadPath = FCPATH . 'uploads/profile_photos';

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $newName = $file->getRandomName();

        $file->move($uploadPath, $newName);

        $photoPath = 'uploads/profile_photos/' . $newName;

        $db = Database::connect();

        $customer = $db->table('customers')
            ->where('id', session()->get('customer_id'))
            ->get()
            ->getRowArray();

        if (!$customer) {
            if (is_file($uploadPath . DIRECTORY_SEPARATOR . $newName)) {
                unlink($uploadPath . DIRECTORY_SEPARATOR . $newName);
            }

            return redirect()->to('/customer/logout');
        }

        // Delete previous profile photo
        if (!empty($customer['profile_photo'])) {
            $oldPhoto = FCPATH . $customer['profile_photo'];

            if (is_file($oldPhoto)) {
                unlink($oldPhoto);
            }
        }

        // Save new photo path
        $db->table('customers')
            ->where('id', session()->get('customer_id'))
            ->update([
                'profile_photo' => $photoPath
            ]);

        // Update session
        session()->set('customer_photo', $photoPath);

        return redirect()->to('/customer/profile')
            ->with('success', 'Profile photo updated successfully!');
    }

    // Update Customer Profile
    public function update()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $name = trim($this->request->getPost('full_name'));
        $email = trim($this->request->getPost('email'));
        $phone = trim($this->request->getPost('phone'));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '') {
            return redirect()->back()
                ->with('error', 'Please enter valid profile details.');
        }

        $db = Database::connect();

        $existing = $db->table('customers')
            ->where('email', $email)
            ->where('id !=', session()->get('customer_id'))
            ->get()
            ->getRowArray();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'This email is already registered.');
        }

        $db->table('customers')
            ->where('id', session()->get('customer_id'))
            ->update([
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone
            ]);

        session()->set('customer_name', $name);

        return redirect()->to('/customer/profile')
            ->with('success', 'Profile updated successfully!');
    }

    // Change Customer Password
    public function changePassword()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        $db = Database::connect();

        $customer = $db->table('customers')
            ->where('id', session()->get('customer_id'))
            ->get()
            ->getRowArray();

        if (!$customer || !password_verify($currentPassword, $customer['password'])) {
            return redirect()->back()
                ->with('error', 'Current password is incorrect.');
        }

        if (strlen($newPassword) < 8) {
            return redirect()->back()
                ->with('error', 'New password must be at least 8 characters.');
        }

        if ($newPassword !== $confirmPassword) {
            return redirect()->back()
                ->with('error', 'New password and confirm password do not match.');
        }

        $db->table('customers')
            ->where('id', session()->get('customer_id'))
            ->update([
                'password' => password_hash($newPassword, PASSWORD_DEFAULT)
            ]);

        return redirect()->to('/customer/profile')
            ->with('success', 'Password changed successfully!');
    }
}
