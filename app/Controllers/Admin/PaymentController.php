<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class PaymentController extends BaseController
{
    public function index()
    {
        // Admin Login Protection
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        $data['payments'] = $db->table('payments')
            ->select('payments.*, customers.full_name, customers.email, bookings.trip_id, bookings.seats, trips.trip_name, trips.destination')
            ->join('customers', 'customers.id = payments.customer_id')
            ->join('bookings', 'bookings.id = payments.booking_id')
            ->join('trips', 'trips.id = bookings.trip_id')
            ->orderBy('payments.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/payment_management', $data);
    }
}
