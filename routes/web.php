<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

// ─── Halaman Utama ────────────────────────────────────────────────────────────
Route::get('/', function () {
    $fields = \App\Models\Field::where('status', 'available')->take(3)->get();
    return view('home', compact('fields'));
})->name('home');

// ─── Auth Routes ──────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Lapangan (Public) ────────────────────────────────────────────────────────
Route::get('/lapangan', [FieldController::class, 'index'])->name('fields.index');
Route::get('/lapangan/{field}', [FieldController::class, 'show'])->name('fields.show');

// ─── Routes yang butuh login ──────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Profil
    Route::get('/profil', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Booking
    Route::get('/lapangan/{field}/booking', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/lapangan/{field}/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/riwayat-booking', [BookingController::class, 'history'])->name('bookings.history');
    Route::patch('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/lapangan/{field}/availability', [BookingController::class, 'checkAvailability'])->name('bookings.availability');

    // Pembayaran
    Route::get('/booking/{booking}/bayar', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/booking/{booking}/bayar', [PaymentController::class, 'store'])->name('payments.store');

    // Review
    Route::post('/booking/{booking}/review', [ReviewController::class, 'store'])->name('reviews.store');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Lapangan
    Route::resource('fields', Admin\FieldController::class);

    // Manajemen Booking
    Route::get('bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/status', [Admin\BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::delete('bookings/{booking}', [Admin\BookingController::class, 'destroy'])->name('bookings.destroy');

    // Manajemen Pembayaran
    Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::patch('payments/{payment}/verify', [Admin\PaymentController::class, 'verify'])->name('payments.verify');
    Route::delete('payments/{payment}', [Admin\PaymentController::class, 'destroy'])->name('payments.destroy');

    // Manajemen User
    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::delete('users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
});
