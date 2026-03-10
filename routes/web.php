<?php

use App\Http\Controllers\Admin\PatientsController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use Illuminate\Support\Facades\Route;

// Root Route: redirects to login if unauthenticated, to /dashboard if authenticated
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
})->name('home');

// Public Routes (no authentication required)
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');

// Protected Routes (authentication required)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
    // User Profile Routes
    Route::get('/user/profile', [\Laravel\Jetstream\Http\Controllers\Livewire\UserProfileController::class, 'show'])
        ->name('profile.show');

    // Control Panel (Dashboard) - Redirects to /admin/dashboard
    Route::get('/dashboard', function () {
        return redirect('/admin/dashboard');
    })->name('dashboard');

    // Support Ticket Routes
    Route::get('/tickets', [\App\Http\Controllers\SupportTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [\App\Http\Controllers\SupportTicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [\App\Http\Controllers\SupportTicketController::class, 'store'])->name('tickets.store');

    // Medical Appointment Routes
    Route::resource('appointments', AppointmentController::class);
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('appointments.updateStatus');

    // Doctor Edition Routes (only for authenticated doctors)
    Route::middleware('auth')->group(function () {
        // [Note: Ideally this should also check if the user is a doctor]
        Route::get('/doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::patch('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
    });

    // Administration Routes - Protected by 'admin' middleware
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Roles
        Route::resource('roles', RoleController::class);

        // Users
        Route::resource('users', UserController::class);

        // Patients
        Route::resource('patients', PatientsController::class);

        // Doctors
        Route::resource('doctors', \App\Http\Controllers\Admin\DoctorController::class);

        Route::get('/doctors/{doctor}/availability', function (\App\Models\Doctor $doctor) {
            return view('admin.doctors.availability', compact('doctor'));
        })->name('doctors.availability');

        // Appointments
        Route::resource('appointments', \App\Http\Controllers\Admin\AppointmentController::class);
        
        // Calendar
        Route::get('/calendar', function () {
            return view('admin.calendar');
        })->name('appointments.calendar');
    });
});
