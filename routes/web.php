<?php

use App\Http\Controllers\Admin\PatientsController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use Illuminate\Support\Facades\Route;

// Ruta raíz: redirige a login si no está autenticado, a /dashboard si lo está
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
})->name('home');

// Rutas públicas (sin autenticación requerida)
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');

// Rutas protegidas (requieren autenticación)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Rutas del Perfil de Usuario
    Route::get('/user/profile', [\Laravel\Jetstream\Http\Controllers\Livewire\UserProfileController::class, 'show'])
        ->name('profile.show');

    // Panel de Control (Dashboard) - Redirige a /admin/dashboard
    Route::get('/dashboard', function () {
        return redirect('/admin/dashboard');
    })->name('dashboard');

    // Rutas para los Tickets de Soporte
    Route::get('/tickets', [\App\Http\Controllers\SupportTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [\App\Http\Controllers\SupportTicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [\App\Http\Controllers\SupportTicketController::class, 'store'])->name('tickets.store');

    // Rutas para Citas Médicas
    Route::resource('appointments', AppointmentController::class);
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('appointments.updateStatus');

    // Rutas de Edición para Doctores (solo para doctores autenticados)
    Route::middleware('auth')->group(function () {
        Route::get('/doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::patch('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
    });

    // Rutas de Administración - Protegidas por el middleware 'admin'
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
