<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::login');

// --- Auth Routes (Pelajar & Umum) ---
$routes->get('/login', 'Auth::login');
$routes->get('/auth/login', 'Auth::login'); // Alias tambahan untuk elak 404
$routes->post('/auth/loginAuth', 'Auth::loginAuth');
$routes->get('/auth/register', 'Auth::register');
$routes->post('/auth/store', 'Auth::store');
$routes->get('/logout', 'Auth::logout');      // Dipadankan dengan sidebar & user_layout
$routes->get('/auth/logout', 'Auth::logout'); // Alias tambahan

// --- Auth Routes (Admin) ---
$routes->get('/admin/login', 'Auth::adminLogin');
$routes->post('/admin/loginAuth', 'Auth::adminLoginAuth');

// --- Dashboard & Equipment ---
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/equipment', 'Equipment::index');

// --- Equipment Management Routes (Dilindungi adminFilter) ---
$routes->group('equipment', ['filter' => 'adminFilter'], function($routes) {
    $routes->post('store', 'Equipment::store');
    $routes->post('update/(:num)', 'Equipment::update/$1');
    $routes->get('delete/(:num)', 'Equipment::delete/$1'); // Disyorkan tukar ke POST nanti
});

// --- Student Booking Routes ---
$routes->get('/booking/history', 'Booking::history');
$routes->post('/booking/store', 'Booking::store');
$routes->post('/booking/cancel/(:num)', 'Booking::cancel/$1');
$routes->post('/booking/returnItem', 'Booking::returnItem');

// --- Laluan Khas Admin Sahaja (Dilindungi adminFilter) ---
$routes->group('admin', ['filter' => 'adminFilter'], function($routes) {
    // URL: /admin/bookings
    $routes->get('bookings', 'AdminBooking::index');
    $routes->post('bookings/update-status', 'AdminBooking::updateStatus');
    $routes->post('bookings/verify-pickup', 'AdminBooking::verifyPickup');
    $routes->get('bookings/export-csv', 'AdminBooking::exportCsv');
    $routes->post('bookings/mark-fine-paid', 'AdminBooking::markFinePaid'); // Dipindahkan ke dalam sini

    // URL: /admin/users (User Management)
    $routes->get('users', 'AdminUser::index');
    $routes->post('users/update-role', 'AdminUser::updateRole');
    $routes->post('users/delete', 'AdminUser::deleteUser');
});

// --- Real-time Notification API Routes ---
$routes->get('/notifications/fetch', 'Dashboard::getUnreadNotifications');
$routes->post('/notifications/read/(:num)', 'Dashboard::markAsRead/$1');

// --- Profile Routes ---
$routes->get('/profile', 'Dashboard::profile');
$routes->post('/profile/update', 'Dashboard::update');