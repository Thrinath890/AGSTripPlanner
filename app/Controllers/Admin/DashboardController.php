<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class DashboardController extends BaseController
{
    public function index()
    {
        // Check Admin Login
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        // Dashboard Cards
        $data['totalTrips'] = $db->table('trips')->countAll();

        $data['totalSeats'] = $db->table('trips')
            ->selectSum('total_seats')
            ->get()
            ->getRow()
            ->total_seats ?? 0;

        $data['availableSeats'] = $db->table('trips')
            ->selectSum('available_seats')
            ->get()
            ->getRow()
            ->available_seats ?? 0;


        // Monthly Bookings Chart - Last 6 Months
        $monthlyBookings = $db->query("
            SELECT
                DATE_FORMAT(created_at, '%b %Y') AS month_name,
                COUNT(*) AS total
            FROM bookings
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
            GROUP BY YEAR(created_at), MONTH(created_at)
            ORDER BY YEAR(created_at), MONTH(created_at)
        ")->getResultArray();

        $data['bookingMonths'] = array_column(
            $monthlyBookings,
            'month_name'
        );

        $data['bookingCounts'] = array_map(
            'intval',
            array_column($monthlyBookings, 'total')
        );


        // Monthly Revenue Chart - Fully Paid Bookings
        $monthlyRevenue = $db->query("
            SELECT
                DATE_FORMAT(created_at, '%b %Y') AS month_name,
                SUM(total_amount) AS revenue
            FROM bookings
            WHERE payment_status = 'Paid'
            AND created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
            GROUP BY YEAR(created_at), MONTH(created_at)
            ORDER BY YEAR(created_at), MONTH(created_at)
        ")->getResultArray();

        $data['revenueMonths'] = array_column(
            $monthlyRevenue,
            'month_name'
        );

        $data['revenueAmounts'] = array_map(
            'floatval',
            array_column($monthlyRevenue, 'revenue')
        );


        // Trip-wise Bookings Chart
        $tripBookings = $db->query("
            SELECT
                trips.trip_name,
                COUNT(bookings.id) AS total_bookings
            FROM trips
            LEFT JOIN bookings
                ON bookings.trip_id = trips.id
            GROUP BY trips.id, trips.trip_name
            ORDER BY total_bookings DESC
        ")->getResultArray();

        $data['tripNames'] = array_column(
            $tripBookings,
            'trip_name'
        );

        $data['tripBookingCounts'] = array_map(
            'intval',
            array_column($tripBookings, 'total_bookings')
        );


        return view('admin/dashboard', $data);
    }
}
