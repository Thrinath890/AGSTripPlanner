<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class BookingController extends BaseController
{
    public function index()
    {
        // Admin Login Protection
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        $data['bookings'] = $db->table('bookings')
            ->select('bookings.*, customers.full_name, customers.email, customers.phone, trips.trip_name, trips.destination')
            ->join('customers', 'customers.id = bookings.customer_id')
            ->join('trips', 'trips.id = bookings.trip_id')
            ->orderBy('bookings.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/view_bookings', $data);
    }

    public function updateStatus()
    {
        // Admin Login Protection
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $bookingId = (int) $this->request->getPost('booking_id');
        $newStatus = $this->request->getPost('booking_status');

        $allowedStatuses = ['Pending', 'Confirmed', 'Cancelled'];

        if ($bookingId <= 0 || !in_array($newStatus, $allowedStatuses, true)) {
            return redirect()->to(site_url('admin/bookings'))
                ->with('error', 'Invalid booking details.');
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            $booking = $db->query(
                'SELECT * FROM bookings WHERE id = ? FOR UPDATE',
                [$bookingId]
            )->getRowArray();

            if (!$booking) {
                $db->transRollback();

                return redirect()->to(site_url('admin/bookings'))
                    ->with('error', 'Booking not found.');
            }

            $oldStatus = $booking['booking_status'];

            if ($oldStatus === $newStatus) {
                $db->transRollback();

                return redirect()->to(site_url('admin/bookings'))
                    ->with('success', 'Booking status is already ' . $newStatus . '.');
            }

            // Restore seats when booking is cancelled
            if ($newStatus === 'Cancelled' && $oldStatus !== 'Cancelled') {
                $db->table('trips')
                    ->set('available_seats', 'available_seats + ' . (int) $booking['seats'], false)
                    ->where('id', $booking['trip_id'])
                    ->update();
            }

            // Reduce seats when cancelled booking is reactivated
            if ($oldStatus === 'Cancelled' && $newStatus !== 'Cancelled') {
                $trip = $db->query(
                    'SELECT * FROM trips WHERE id = ? FOR UPDATE',
                    [$booking['trip_id']]
                )->getRowArray();

                if (!$trip || $trip['available_seats'] < $booking['seats']) {
                    $db->transRollback();

                    return redirect()->to(site_url('admin/bookings'))
                        ->with('error', 'Not enough available seats to reactivate this booking.');
                }

                $db->table('trips')
                    ->set('available_seats', 'available_seats - ' . (int) $booking['seats'], false)
                    ->where('id', $booking['trip_id'])
                    ->update();
            }

            // Update booking status
            $db->table('bookings')
                ->where('id', $bookingId)
                ->update(['booking_status' => $newStatus]);

            // Create customer notification when booking is confirmed
            if ($newStatus === 'Confirmed') {

                $db->table('notifications')->insert([
                    'customer_id' => $booking['customer_id'],
                    'title' => 'Booking Confirmed',
                    'message' => 'Your booking #' . $bookingId . ' has been confirmed successfully. Thank you for choosing AGS Trip Planner.',
                    'is_read' => 0
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database update failed.');
            }

            $db->transCommit();

            return redirect()->to(site_url('admin/bookings'))
                ->with('success', 'Booking status updated successfully.');

        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to(site_url('admin/bookings'))
                ->with('error', 'Unable to update booking status.');
        }
    }
}
