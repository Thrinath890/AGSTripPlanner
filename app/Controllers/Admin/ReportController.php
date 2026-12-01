<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController extends BaseController
{
    private function getReportData()
    {
        $db = Database::connect();

        $totalBookings = $db->table('bookings')
            ->countAllResults();

        $totalCustomers = $db->table('customers')
            ->countAllResults();

        $successfulPayments = $db->table('payments')
            ->where('payment_status', 'Success')
            ->countAllResults();

        $pendingPayments = $db->table('payments')
            ->where('payment_status', 'Pending')
            ->countAllResults();

        $revenue = $db->table('payments')
            ->selectSum('amount')
            ->where('payment_status', 'Success')
            ->get()
            ->getRowArray();

        $tripReports = $db->table('trips')
            ->select('trips.trip_name, trips.destination, COUNT(bookings.id) AS total_bookings, COALESCE(SUM(bookings.seats), 0) AS booked_seats')
            ->join('bookings', 'bookings.trip_id = trips.id', 'left')
            ->groupBy('trips.id')
            ->orderBy('trips.id', 'DESC')
            ->get()
            ->getResultArray();

        return [
            'totalBookings' => $totalBookings,
            'totalCustomers' => $totalCustomers,
            'successfulPayments' => $successfulPayments,
            'pendingPayments' => $pendingPayments,
            'totalRevenue' => $revenue['amount'] ?? 0,
            'tripReports' => $tripReports
        ];
    }

    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = $this->getReportData();

        return view('admin/reports', $data);
    }

    // Download PDF Report
    public function downloadPdf()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = $this->getReportData();

        $html = view('admin/pdf_report', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $dompdf->stream('AGS_Trip_Planner_Report.pdf', [
            'Attachment' => true
        ]);

        exit;
    }
}
