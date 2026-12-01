<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class CustomerController extends BaseController
{
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        $customers = $db->table('customers')
            ->select('id, full_name, email, phone, created_at')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/view_customers', [
            'customers' => $customers
        ]);
    }

    // Customer Booking History
    public function bookingHistory($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        $customer = $db->table('customers')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$customer) {
            return redirect()->to('/admin/customers');
        }

        $bookings = $db->table('bookings')
            ->select("
                bookings.*,
                trips.trip_name,
                trips.destination,
                COALESCE(SUM(
                    CASE
                        WHEN payments.payment_status = 'Success'
                        THEN payments.amount
                        ELSE 0
                    END
                ), 0) AS paid_amount
            ")
            ->join('trips', 'trips.id = bookings.trip_id')
            ->join('payments', 'payments.booking_id = bookings.id', 'left')
            ->where('bookings.customer_id', $id)
            ->groupBy('bookings.id')
            ->orderBy('bookings.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/customer_booking_history', [
            'customer' => $customer,
            'bookings' => $bookings
        ]);
    }
}
