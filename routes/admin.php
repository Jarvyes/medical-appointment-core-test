<?php

use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PatientsController;

Route::get('/', function (){
    return view('admin.dashboard');
})->name('dashboard');

//Gestion de roles
Route::resource('roles', RoleController::class);

//Gestion de usuarios
Route::resource('users', UserController::class);

//Gestion de pacientes
Route::resource('patients', PatientsController::class);

use App\Http\Controllers\Admin\AppointmentController;
//Gestion de citas
Route::resource('appointments', AppointmentController::class);

Route::get('/doctors/{doctor}/availability', function (\App\Models\Doctor $doctor) {
    return view('admin.doctors.availability', compact('doctor'));
})->name('doctors.availability');

Route::get('/calendar', function () {
    return view('admin.calendar');
})->name('appointments.calendar');
