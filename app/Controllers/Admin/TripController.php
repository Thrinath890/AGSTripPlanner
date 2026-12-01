<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class TripController extends BaseController
{
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        return view('admin/add_trip');
    }

    // Save New Trip
    public function save()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        $totalSeats = (int) $this->request->getPost('total_seats');

        $data = [
            'trip_name'       => $this->request->getPost('trip_name'),
            'destination'     => $this->request->getPost('destination'),
            'description'     => $this->request->getPost('description'),
            'start_date'      => $this->request->getPost('start_date'),
            'end_date'        => $this->request->getPost('end_date'),
            'price'           => $this->request->getPost('price'),
            'advance_amount'  => $this->request->getPost('advance_amount'),
            'total_seats'     => $totalSeats,
            'available_seats' => $totalSeats,
            'status'          => 'Active'
        ];

        $db->table('trips')->insert($data);

        return redirect()->to('/admin/trips')
            ->with('success', 'Trip Added Successfully!');
    }

    // Display All Trips with Search and Filter
    public function viewAll()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        $search = trim($this->request->getGet('search') ?? '');
        $destination = trim($this->request->getGet('destination') ?? '');
        $status = trim($this->request->getGet('status') ?? '');

        $builder = $db->table('trips');

        if ($search !== '') {
            $builder->groupStart()
                ->like('trip_name', $search)
                ->orLike('destination', $search)
                ->groupEnd();
        }

        if ($destination !== '') {
            $builder->where('destination', $destination);
        }

        if ($status !== '') {
            $builder->where('status', $status);
        }

        $data['trips'] = $builder
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $data['search'] = $search;
        $data['selectedDestination'] = $destination;
        $data['selectedStatus'] = $status;

        $data['destinations'] = $db->table('trips')
            ->select('destination')
            ->distinct()
            ->orderBy('destination', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/view_trips', $data);
    }

    // Change Trip Status
    public function changeStatus($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $newStatus = $this->request->getPost('status');

        if (!in_array($newStatus, ['Active', 'Inactive'], true)) {
            return redirect()->back()
                ->with('error', 'Invalid trip status!');
        }

        $db = Database::connect();

        $trip = $db->table('trips')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$trip) {
            return redirect()->back()
                ->with('error', 'Trip not found!');
        }

        $db->table('trips')
            ->where('id', $id)
            ->update(['status' => $newStatus]);

        return redirect()->back()
            ->with('success', 'Trip status changed to ' . $newStatus . ' successfully!');
    }

    // Edit Trip Page
    public function edit($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        $trip = $db->table('trips')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$trip) {
            return redirect()->to('/admin/trips')
                ->with('error', 'Trip not found!');
        }

        return view('admin/edit_trip', [
            'trip' => $trip
        ]);
    }

    // Update Trip
    public function update($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        $trip = $db->table('trips')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$trip) {
            return redirect()->to('/admin/trips')
                ->with('error', 'Trip not found!');
        }

        $totalSeats = (int) $this->request->getPost('total_seats');

        $availableSeats = $totalSeats - (
            (int) $trip['total_seats'] - (int) $trip['available_seats']
        );

        if ($totalSeats < 1 || $availableSeats < 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Total seats cannot be less than already booked seats!');
        }

        $data = [
            'trip_name'       => $this->request->getPost('trip_name'),
            'destination'     => $this->request->getPost('destination'),
            'description'     => $this->request->getPost('description'),
            'start_date'      => $this->request->getPost('start_date'),
            'end_date'        => $this->request->getPost('end_date'),
            'price'           => $this->request->getPost('price'),
            'advance_amount'  => $this->request->getPost('advance_amount'),
            'total_seats'     => $totalSeats,
            'available_seats' => $availableSeats
        ];

        $db->table('trips')
            ->where('id', $id)
            ->update($data);

        return redirect()->to('/admin/trips')
            ->with('success', 'Trip Updated Successfully!');
    }

    // Delete Trip
    public function delete($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $db = Database::connect();

        $bookingCount = $db->table('bookings')
            ->where('trip_id', $id)
            ->countAllResults();

        if ($bookingCount > 0) {
            return redirect()->to('/admin/trips')
                ->with('error', 'This trip has bookings. It cannot be deleted.');
        }

        $db->table('trips')
            ->where('id', $id)
            ->delete();

        return redirect()->to('/admin/trips')
            ->with('success', 'Trip Deleted Successfully!');
    }
}
