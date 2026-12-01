<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use Config\Database;

class NotificationController extends BaseController
{
    // Display customer notifications
    public function index()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $db = Database::connect();

        $customerId = session()->get('customer_id');

        $notifications = $db->table('notifications')
            ->where('customer_id', $customerId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        return view('customer/notifications', [
            'notifications' => $notifications
        ]);
    }

    // Mark notification as read
    public function markRead($id)
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $db = Database::connect();

        $db->table('notifications')
            ->where('id', $id)
            ->where('customer_id', session()->get('customer_id'))
            ->update(['is_read' => 1]);

        return redirect()->to('/customer/notifications');
    }
}
