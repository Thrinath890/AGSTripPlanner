<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use Config\Database;

class TripController extends BaseController
{
    // DISPLAY ACTIVE TRIPS
    public function index()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $db = Database::connect();

        $data['trips'] = $db->table('trips')
            ->where('status', 'Active')
            ->where('available_seats >', 0)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        return view('customer/trips', $data);
    }

    // TRIP DETAILS
    public function details($id)
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $db = Database::connect();

        $trip = $db->table('trips')
            ->where('id', (int) $id)
            ->where('status', 'Active')
            ->get()
            ->getRowArray();

        if (!$trip) {
            return redirect()->to('/customer/trips')
                ->with('error', 'Trip not found!');
        }

        return view('customer/trip_details', ['trip' => $trip]);
    }

    // BOOKING PAGE
    public function booking($id)
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $db = Database::connect();

        $trip = $db->table('trips')
            ->where('id', (int) $id)
            ->where('status', 'Active')
            ->where('available_seats >', 0)
            ->get()
            ->getRowArray();

        if (!$trip) {
            return redirect()->to('/customer/trips')
                ->with('error', 'Trip not available!');
        }

        return view('customer/booking', ['trip' => $trip]);
    }

    // SAVE BOOKING
    public function saveBooking()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $customerId = (int) session()->get('customer_id');
        $tripId = (int) $this->request->getPost('trip_id');
        $seats = (int) $this->request->getPost('seats');

        if ($customerId < 1 || $tripId < 1 || $seats < 1) {
            return redirect()->to('/customer/trips')
                ->with('error', 'Invalid booking details!');
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            $trip = $db->query(
                "SELECT * FROM trips
                 WHERE id = ? AND status = 'Active'
                 FOR UPDATE",
                [$tripId]
            )->getRowArray();

            if (!$trip || $trip['available_seats'] < $seats) {
                $db->transRollback();

                return redirect()->to('/customer/trips')
                    ->with('error', 'Not enough seats available!');
            }

            $totalAmount = $trip['price'] * $seats;
            $advanceAmount = $trip['advance_amount'] * $seats;
            $remainingAmount = $totalAmount - $advanceAmount;

            $updated = $db->table('trips')
                ->set('available_seats', 'available_seats - ' . $seats, false)
                ->where('id', $tripId)
                ->where('available_seats >=', $seats)
                ->update();

            if (!$updated || $db->affectedRows() !== 1) {
                $db->transRollback();

                return redirect()->to('/customer/trips')
                    ->with('error', 'Seat booking failed!');
            }

            $bookingData = [
                'customer_id' => $customerId,
                'trip_id' => $tripId,
                'seats' => $seats,
                'total_amount' => $totalAmount,
                'advance_amount' => $advanceAmount,
                'remaining_amount' => $remainingAmount,
                'booking_status' => 'Pending',
                'payment_status' => 'Unpaid'
            ];

            $db->table('bookings')->insert($bookingData);

            if ($db->transStatus() === false || $db->insertID() < 1) {
                $db->transRollback();

                return redirect()->to('/customer/trips')
                    ->with('error', 'Booking failed!');
            }

            $db->transCommit();

            return redirect()->to('/customer/my-bookings')
                ->with('success', 'Booking Successful!');

        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/customer/trips')
                ->with('error', 'Booking failed. Please try again!');
        }
    }

    // MY BOOKINGS
    public function myBookings()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $customerId = (int) session()->get('customer_id');
        $db = Database::connect();

        $data['bookings'] = $db->table('bookings')
            ->select('bookings.*, trips.trip_name, trips.destination, trips.start_date, trips.end_date')
            ->join('trips', 'trips.id = bookings.trip_id')
            ->where('bookings.customer_id', $customerId)
            ->orderBy('bookings.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('customer/my_bookings', $data);
    }

    // CANCEL BOOKING
    public function cancelBooking($id)
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $customerId = (int) session()->get('customer_id');
        $bookingId = (int) $id;

        if ($customerId < 1 || $bookingId < 1) {
            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Invalid booking details!');
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            // Check booking ownership and lock the booking row
            $booking = $db->query(
                "SELECT * FROM bookings
                 WHERE id = ? AND customer_id = ?
                 FOR UPDATE",
                [$bookingId, $customerId]
            )->getRowArray();

            if (!$booking) {
                $db->transRollback();

                return redirect()->to('/customer/my-bookings')
                    ->with('error', 'Booking not found!');
            }

            // Only Pending and Unpaid bookings can be cancelled
            if (
                $booking['booking_status'] !== 'Pending' ||
                $booking['payment_status'] !== 'Unpaid'
            ) {
                $db->transRollback();

                return redirect()->to('/customer/my-bookings')
                    ->with('error', 'This booking cannot be cancelled!');
            }

            // Update booking status
            $db->table('bookings')
                ->where('id', $bookingId)
                ->where('customer_id', $customerId)
                ->update([
                    'booking_status' => 'Cancelled'
                ]);

            if ($db->transStatus() === false) {
                $db->transRollback();

                return redirect()->to('/customer/my-bookings')
                    ->with('error', 'Cancellation failed!');
            }

            // Restore available seats
            $db->table('trips')
                ->set(
                    'available_seats',
                    'available_seats + ' . (int) $booking['seats'],
                    false
                )
                ->where('id', (int) $booking['trip_id'])
                ->update();

            if ($db->transStatus() === false) {
                $db->transRollback();

                return redirect()->to('/customer/my-bookings')
                    ->with('error', 'Cancellation failed!');
            }

            $db->transCommit();

            return redirect()->to('/customer/my-bookings')
                ->with('success', 'Booking Cancelled Successfully!');

        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Cancellation failed. Please try again!');
        }
    }
}
