<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use Config\Database;
use Dompdf\Dompdf;
use Dompdf\Options;

class PaymentController extends BaseController
{
    // PAYMENT PAGE
    public function index($bookingId)
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $db = Database::connect();

        $customerId = (int) session()->get('customer_id');
        $bookingId = (int) $bookingId;

        $booking = $db->table('bookings')
            ->where('id', $bookingId)
            ->where('customer_id', $customerId)
            ->get()
            ->getRowArray();

        if (!$booking) {
            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Booking not found!');
        }

        if ($booking['booking_status'] === 'Cancelled') {
            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Cancelled booking cannot be paid!');
        }

        if ($booking['payment_status'] === 'Paid') {
            return redirect()->to('/customer/my-bookings')
                ->with('error', 'This booking is already fully paid!');
        }

        return view('customer/payment', [
            'booking' => $booking
        ]);
    }


    // PROCESS PAYMENT
    public function process()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $customerId = (int) session()->get('customer_id');

        $bookingId = (int) $this->request->getPost('booking_id');

        $paymentType = $this->request->getPost('payment_type');

        if (
            $customerId < 1 ||
            $bookingId < 1 ||
            !in_array($paymentType, ['Advance', 'Remaining'], true)
        ) {
            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Invalid payment details!');
        }

        $db = Database::connect();

        $db->transBegin();

        // Lock booking row to prevent duplicate payments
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

        // Cancelled booking protection
        if ($booking['booking_status'] === 'Cancelled') {
            $db->transRollback();

            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Cancelled booking cannot be paid!');
        }

        $currentStatus = $booking['payment_status'];

        // Check payment type and amount
        if ($paymentType === 'Advance') {

            if ($currentStatus !== 'Unpaid') {
                $db->transRollback();

                return redirect()->to('/customer/my-bookings')
                    ->with('error', 'Advance payment already completed!');
            }

            $amount = (float) $booking['advance_amount'];

        } else {

            if ($currentStatus !== 'Advance Paid') {
                $db->transRollback();

                return redirect()->to('/customer/my-bookings')
                    ->with('error', 'Please complete advance payment first!');
            }

            $amount = (float) $booking['remaining_amount'];
        }

        if ($amount <= 0) {
            $db->transRollback();

            return redirect()->to('/customer/my-bookings')
                ->with('error', 'No payment amount is due!');
        }

        // Save payment
        $paymentData = [
            'booking_id'     => $bookingId,
            'customer_id'    => $customerId,
            'amount'         => $amount,
            'payment_type'   => $paymentType,
            'payment_method' => 'Demo Payment',
            'transaction_id' => 'DEMO-' . uniqid(),
            'payment_status' => 'Success'
        ];

        $db->table('payments')->insert($paymentData);

        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Payment could not be saved!');
        }

        // Update booking payment status
        $newStatus = ($paymentType === 'Advance')
            ? 'Advance Paid'
            : 'Paid';

        $db->table('bookings')
            ->where('id', $bookingId)
            ->where('customer_id', $customerId)
            ->update([
                'payment_status' => $newStatus
            ]);

        // Create customer notification
        $notificationTitle = ($paymentType === 'Advance')
            ? 'Advance Payment Successful'
            : 'Remaining Payment Successful';

        $notificationMessage = ($paymentType === 'Advance')
            ? 'Your advance payment of Rs. ' . number_format($amount, 2) . ' for booking #' . $bookingId . ' was successful.'
            : 'Your remaining payment of Rs. ' . number_format($amount, 2) . ' for booking #' . $bookingId . ' was successful. Your total payment is now complete.';

        $db->table('notifications')->insert([
            'customer_id' => $customerId,
            'title'       => $notificationTitle,
            'message'     => $notificationMessage,
            'is_read'     => 0
        ]);

        // Check transaction
        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Payment could not be completed!');
        }

        $db->transCommit();

        return redirect()->to('/customer/my-bookings')
            ->with('success', 'Demo payment successful!');
    }


    // PAYMENT HISTORY
    public function history()
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $db = Database::connect();

        $customerId = (int) session()->get('customer_id');

        $data['payments'] = $db->table('payments')
            ->select('payments.*, bookings.trip_id, trips.trip_name')
            ->join('bookings', 'bookings.id = payments.booking_id')
            ->join('trips', 'trips.id = bookings.trip_id')
            ->where('payments.customer_id', $customerId)
            ->orderBy('payments.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('customer/payment_history', $data);
    }


    // DOWNLOAD BOOKING INVOICE PDF
    public function downloadInvoice($bookingId)
    {
        if (!session()->get('customer_logged_in')) {
            return redirect()->to('/customer/login');
        }

        $db = Database::connect();

        $customerId = (int) session()->get('customer_id');
        $bookingId = (int) $bookingId;

        $booking = $db->table('bookings')
            ->select('bookings.*, trips.trip_name, trips.destination, trips.start_date, trips.end_date, customers.full_name, customers.email, customers.phone')
            ->join('trips', 'trips.id = bookings.trip_id')
            ->join('customers', 'customers.id = bookings.customer_id')
            ->where('bookings.id', $bookingId)
            ->where('bookings.customer_id', $customerId)
            ->get()
            ->getRowArray();

        if (!$booking) {
            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Booking not found!');
        }

        if ($booking['payment_status'] !== 'Paid') {
            return redirect()->to('/customer/my-bookings')
                ->with('error', 'Complete payment to download invoice!');
        }

        $data['booking'] = $booking;

        $html = view('customer/invoice_pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream(
            'AGS-Booking-Invoice-' . $bookingId . '.pdf',
            ['Attachment' => true]
        );
    }
}
