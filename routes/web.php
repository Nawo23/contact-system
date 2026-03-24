<?php

use App\Livewire\AdminDeviceApproval;
use App\Livewire\ContactManager;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Authenticated & Verified Users Group
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard (Root URL for logged-in users)
    Route::get('/', ContactManager::class)->name('dashboard');

    // Admin Device Approval Page
    Route::get('/admin/approvals', AdminDeviceApproval::class)->name('admin.devices');
    
    // Profile Page (from Breeze)
    Route::view('profile', 'profile')->name('profile');
});

// 2. Include Auth Routes (Login, Register, Logout, etc.)
// This file automatically handles /login, /register, /forgot-password etc.
require __DIR__.'/auth.php';