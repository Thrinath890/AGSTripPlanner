<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('testdb', 'TestDB::index');

$routes->get('admin/trips', 'Admin\TripController::index');
$routes->post('admin/trips/save', 'Admin\TripController::save');

$routes->get('admin/view-trips', 'Admin\TripController::viewAll');

$routes->get('admin/dashboard', 'Admin\DashboardController::index');

$routes->get('customer/register', 'Customer\AuthController::register');
$routes->post('customer/register/save', 'Customer\AuthController::saveRegister');

$routes->get('customer/login', 'Customer\AuthController::login');
$routes->post('customer/login/check', 'Customer\AuthController::checkLogin');
$routes->get('customer/logout', 'Customer\AuthController::logout');

$routes->get('customer/trips', 'Customer\TripController::index');
$routes->get('customer/trip-details/(:num)', 'Customer\TripController::details/$1');

$routes->get('customer/booking/(:num)', 'Customer\TripController::booking/$1');

$routes->post('customer/booking/save', 'Customer\TripController::saveBooking');

$routes->get('customer/my-bookings', 'Customer\TripController::myBookings');

$routes->get('customer/payment/(:num)', 'Customer\PaymentController::index/$1');

$routes->post('customer/payment/process', 'Customer\PaymentController::process');

$routes->get('customer/payment-history', 'Customer\PaymentController::history');

$routes->get('admin/bookings', 'Admin\BookingController::index');

$routes->post('admin/bookings/update-status', 'Admin\BookingController::updateStatus');

$routes->get('admin/payments', 'Admin\PaymentController::index');

$routes->get('customer/dashboard', 'Customer\AuthController::dashboard');

$routes->get('customer/profile', 'Customer\ProfileController::index');
$routes->post('customer/profile/update', 'Customer\ProfileController::update');

$routes->post('customer/profile/change-password', 'Customer\ProfileController::changePassword');

$routes->get('admin/login', 'Admin\AuthController::login');
$routes->post('admin/check-login', 'Admin\AuthController::checkLogin');

$routes->get('admin/logout', 'Admin\AuthController::logout');

$routes->get('admin/customers', 'Admin\CustomerController::index');

$routes->get('admin/customer-bookings/(:num)', 'Admin\CustomerController::bookingHistory/$1');

$routes->get('admin/reports', 'Admin\ReportController::index');

$routes->get('admin/reports/download-pdf', 'Admin\ReportController::downloadPdf');

// Customer Notifications
$routes->get('customer/notifications', 'Customer\NotificationController::index');
$routes->get('customer/notifications/read/(:num)', 'Customer\NotificationController::markRead/$1');

// Admin Edit and Delete Trips
$routes->get('admin/trips/edit/(:num)', 'Admin\TripController::edit/$1');
$routes->post('admin/trips/update/(:num)', 'Admin\TripController::update/$1');
$routes->get('admin/trips/delete/(:num)', 'Admin\TripController::delete/$1');

$routes->post('admin/trips/change-status/(:num)', 'Admin\TripController::changeStatus/$1');

$routes->post('customer/cancel-booking/(:num)', 'Customer\TripController::cancelBooking/$1');

$routes->get('customer/download-invoice/(:num)', 'Customer\PaymentController::downloadInvoice/$1');

$routes->post('customer/profile/upload-photo', 'Customer\ProfileController::uploadPhoto');