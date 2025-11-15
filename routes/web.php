<?php
// routes/web.php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\NotarialJournalController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\Client\AppointmentController as ClientAppointmentController;

// Public routes
Route::get('/', function () {
    if (Auth::check()) {
        return view('client.welcome');
    }
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Client routes
Route::middleware(['auth'])->group(function () {
    Route::get('/client/welcome', function () {
        return view('client.welcome');
    })->name('client.welcome');
    Route::get('/client/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
    Route::get('client/appointments/availability', [ClientAppointmentController::class, 'availability'])->name('client.appointments.availability');
    Route::resource('client/appointments', ClientAppointmentController::class, ['names' => 'client.appointments']);
});

// Admin routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Appointments
    Route::resource('appointments', 'App\Http\Controllers\Admin\AppointmentController');

    // Notarial Journal
    Route::resource('journal', 'App\Http\Controllers\Admin\NotarialJournalController');

    // Client Management
    Route::resource('clients', 'App\Http\Controllers\Admin\ClientManagementController');

    // Reports
    Route::get('reports', [AdminController::class, 'reports'])->name('reports.index');
    Route::get('reports/appointments', [AdminController::class, 'appointmentsReport'])->name('reports.appointments');
    Route::get('reports/revenue', [AdminController::class, 'revenueReport'])->name('reports.revenue');
    Route::get('reports/services', [AdminController::class, 'servicesReport'])->name('reports.services');
    Route::get('reports/export/{type}', [AdminController::class, 'exportReport'])->name('reports.export');

    // Settings
    Route::get('settings', [AdminController::class, 'settings'])->name('settings.index');
    Route::post('settings', [AdminController::class, 'updateSettings'])->name('settings.update');

    // User Management
    Route::resource('users', 'App\Http\Controllers\Admin\UserManagementController');
});

// Admin middleware
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    // Add any admin-only routes here
});