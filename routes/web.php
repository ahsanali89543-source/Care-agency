<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StaffRequestController;
use Illuminate\Support\Facades\Route;

// ==========================================
// Public Website Routes
// ==========================================

Route::get('/', [PageController::class, 'home'])
    ->name('home');

Route::get('/services', [PageController::class, 'sectors'])
    ->name('sectors');

Route::get('/services/{slug}', [PageController::class, 'sector'])
    ->name('sectors.show');

// ==========================================
// Job Applications
// ==========================================

Route::get('/find-work', [ApplicationController::class, 'apply'])
    ->name('apply');

Route::post('/find-work', [ApplicationController::class, 'storeApplication'])
    ->middleware('throttle:10,1')
    ->name('apply.store');

// ==========================================
// Staff Requests
// ==========================================

Route::get('/request-staff', [StaffRequestController::class, 'requestStaff'])
    ->name('request-staff');

Route::post('/request-staff', [StaffRequestController::class, 'storeStaffRequest'])
    ->middleware('throttle:10,1')
    ->name('request-staff.store');

// ==========================================
// Contact
// ==========================================

Route::get('/contact', [ContactController::class, 'contact'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'storeContact'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// ==========================================
// Admin Authentication Routes
// ==========================================

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// ==========================================
// Protected Admin Routes
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        // Job Applications
        Route::get('/applications', [AdminController::class, 'applications'])
            ->name('applications');

        Route::delete('/applications/{id}', [AdminController::class, 'destroyApplication'])
            ->name('applications.destroy');

        // Staff Requests
        Route::get('/staff-requests', [AdminController::class, 'staffRequests'])
            ->name('staff-requests');

        Route::delete('/staff-requests/{id}', [AdminController::class, 'destroyStaffRequest'])
            ->name('staff-requests.destroy');

        // Contact Messages
        Route::get('/contacts', [AdminController::class, 'contacts'])
            ->name('contacts');

        Route::delete('/contacts/{id}', [AdminController::class, 'destroyContact'])
            ->name('contacts.destroy');
        
        Route::get('/applications/{application}/cv', [AdminController::class, 'downloadCv'])
            ->name('applications.cv');
    });