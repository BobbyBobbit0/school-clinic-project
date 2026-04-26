<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Nurse\DashboardController as NurseDashboard;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboard;
use App\Http\Controllers\Student\PortalController as StudentPortal;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ConsultationRequestController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - School Clinic Management System
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/login', [LoginController::class, 'showRoleSelection'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Nurse Routes
Route::middleware(['auth', 'role:nurse'])->prefix('nurse')->name('nurse.')->group(function () {
    Route::get('/dashboard', [NurseDashboard::class, 'index'])->name('dashboard');
    Route::get('/appointments', [NurseDashboard::class, 'appointments'])->name('appointments');
    Route::get('/student-records', [NurseDashboard::class, 'records'])->name('records');
    Route::get('/medication-log', [NurseDashboard::class, 'medication'])->name('medication');
    Route::get('/referrals', [NurseDashboard::class, 'referrals'])->name('referrals');
    Route::get('/reports', [NurseDashboard::class, 'reports'])->name('reports');
});

// Doctor Routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorDashboard::class, 'index'])->name('dashboard');
    Route::get('/consultations', [ConsultationRequestController::class, 'index'])->name('consultations');
    Route::post('/consultations/{consultationRequest}/accept', [ConsultationRequestController::class, 'accept'])->name('consultations.accept');
    Route::get('/consultations/{consultationRequest}', [ConsultationRequestController::class, 'show'])->name('consultations.show');
    Route::post('/consultations/{consultationRequest}/decline', [ConsultationRequestController::class, 'decline'])->name('consultations.decline');
    Route::get('/prescriptions', [DoctorDashboard::class, 'prescriptions'])->name('prescriptions');
    Route::get('/medical-history', [DoctorDashboard::class, 'history'])->name('history');
    Route::get('/referral-responses', [DoctorDashboard::class, 'referral_responses'])->name('referral_responses');
    Route::get('/schedule', [DoctorDashboard::class, 'schedule'])->name('schedule');
});

// Student/Patient Routes
Route::middleware(['auth', 'role:student'])->prefix('portal')->name('student.')->group(function () {
    Route::get('/my-info', [StudentPortal::class, 'profile'])->name('profile');
    Route::get('/health-records', [StudentPortal::class, 'records'])->name('records');
    Route::get('/appointments', [StudentPortal::class, 'appointments'])->name('appointments');
    Route::get('/medication-reminders', [StudentPortal::class, 'reminders'])->name('reminders');
    Route::get('/request-appointment', [StudentPortal::class, 'request'])->name('request');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');