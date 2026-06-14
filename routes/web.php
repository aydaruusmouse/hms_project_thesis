<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\LaboratoryOrderController;
use App\Http\Controllers\PatientController;
use App\Support\Role;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

Route::post('logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    $viewPatients = Role::withAdmin(Role::RECEPTION, Role::LAB, Role::DOCTOR);
    $managePatients = Role::withAdmin(Role::RECEPTION);
    $viewDoctors = Role::withAdmin(Role::RECEPTION);
    $manageDoctors = Role::withAdmin(Role::ADMIN);
    $appointments = Role::withAdmin(Role::RECEPTION, Role::DOCTOR);
    $laboratory = Role::withAdmin(Role::LAB, Role::DOCTOR);
    $labResults = Role::withAdmin(Role::LAB);

    // Patients — static routes before {patient}
    Route::middleware('role:'.$viewPatients)->group(function () {
        Route::get('patients', [PatientController::class, 'index'])->name('patients.index');
    });

    Route::middleware('role:'.$managePatients)->group(function () {
        Route::get('patients/create', [PatientController::class, 'create'])->name('patients.create');
        Route::post('patients', [PatientController::class, 'store'])->name('patients.store');
        Route::get('patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
    });

    Route::middleware('role:'.$viewPatients)->group(function () {
        Route::get('patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    });

    // Doctors — static routes before {doctor}
    Route::middleware('role:'.$manageDoctors)->group(function () {
        Route::get('doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
        Route::post('doctors', [DoctorController::class, 'store'])->name('doctors.store');
    });

    Route::middleware('role:'.$viewDoctors)->group(function () {
        Route::get('doctors', [DoctorController::class, 'index'])->name('doctors.index');
        Route::get('doctors/{doctor}/lab-results', [DoctorController::class, 'labResults'])->name('doctors.lab-results');
        Route::get('doctors/{doctor}/patients/{patient}/lab-results', [DoctorController::class, 'patientLabResults'])
            ->name('doctors.patient-lab-results');
    });

    Route::middleware('role:'.$manageDoctors)->group(function () {
        Route::get('doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::put('doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
    });

    Route::middleware('role:'.$viewDoctors)->group(function () {
        Route::get('doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');
    });

    // Appointments
    Route::middleware('role:'.$appointments)->group(function () {
        Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::get('appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
        Route::put('appointments/{appointment}/consultation', [AppointmentController::class, 'saveConsultation'])
            ->name('appointments.consultation');
        Route::get('appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
        Route::put('appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    });

    // Laboratory
    Route::middleware('role:'.$laboratory)->group(function () {
        Route::get('laboratory', [LaboratoryOrderController::class, 'index'])->name('laboratory.index');
        Route::get('laboratory/create', [LaboratoryOrderController::class, 'create'])->name('laboratory.create');
        Route::post('laboratory', [LaboratoryOrderController::class, 'store'])->name('laboratory.store');
    });

    Route::middleware('role:'.$labResults)->group(function () {
        Route::get('laboratory/{order}/edit', [LaboratoryOrderController::class, 'edit'])->name('laboratory.edit');
        Route::put('laboratory/{order}', [LaboratoryOrderController::class, 'update'])->name('laboratory.update');
    });

    // Doctor-only
    Route::middleware('role:'.Role::DOCTOR)->group(function () {
        Route::get('my-profile', [DoctorController::class, 'myProfile'])->name('doctors.my-profile');
        Route::get('my-lab-results', [DoctorController::class, 'myLabResults'])->name('doctors.my-lab-results');
        Route::get('my-lab-results/patients/{patient}', [DoctorController::class, 'myPatientLabResults'])
            ->name('doctors.my-patient-lab-results');
    });
});
