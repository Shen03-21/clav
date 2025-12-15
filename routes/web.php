<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('landingpage');
});

// Dashboard routes (serve blade views directly)
Route::view('/admin', 'admindashboard.admindashboard')->name('admin.dashboard');
Route::view('/admin/reports', 'admindashboard.reports')->name('admin.reports');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']) ->name('register');

// Optional: direct logout view (for after logout message)
Route::view('/admin/log-out', 'admindashboard.log-out')->name('admin.logout');
Route::view('/department-heads', 'DepartmentHeads.Departmentsdashboard')->name('department.dashboard');
Route::view('/User', 'usersdashboard.userdashboard')->name('user.dashboard');

Route::post('/adduser', [AdminController::class, 'store'])->name('admin.users.store');
