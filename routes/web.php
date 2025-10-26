<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminHotelController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\AdminKamarController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\HomeController;

// Homepage - Update ke Controller
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route untuk customer/public
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/all-hotels', [HotelController::class, 'allHotels'])->name('all-hotels'); // Diubah ke controller
Route::get('/hotel/{id}', [HotelController::class, 'show'])->name('hotel.show'); // Diubah parameter ke {id}
Route::post('/hotels/search', [HotelController::class, 'search'])->name('hotels.search');
Route::get('/hotels/search', function() {
    return redirect()->route('home')->with('error', 'Mohon gunakan form pencarian untuk mencari hotel.');
});
Route::get('/results', [HotelController::class, 'results'])->name('results');

// Hapus route duplikat
// Route::get('/hotels/results', [HotelController::class, 'results'])->name('hotels.results');

// Area wajib login
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard umum
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Reservasi & Payment
    Route::get('/kamar/{id}/reservasi', [ReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/{id}/detail', [ReservasiController::class, 'detail'])->name('reservasi.detail');
    Route::get('/payment/{id}', [PaymentController::class, 'createPayment'])->name('payment.create');
    Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
    Route::post('/payment/update-status', [PaymentController::class, 'updateStatus'])->name('payment.updateStatus');
    Route::post('/payment/update-status/{id}', [PaymentController::class, 'updateStatusById'])->name('payment.updateStatusById');

    // Profile user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('admin.hotel.index');
    })->name('dashboard');

    Route::name('hotel.')->group(function () {
        Route::get('/hotels', [AdminHotelController::class, 'index'])->name('index');
        Route::get('/hotels/create', [AdminHotelController::class, 'create'])->name('create');
        Route::post('/hotels', [AdminHotelController::class, 'store'])->name('store');
        Route::get('/hotels/{id}/edit', [AdminHotelController::class, 'edit'])->name('edit');
        Route::put('/hotels/{id}', [AdminHotelController::class, 'update'])->name('update');
        Route::delete('/hotels/{id}', [AdminHotelController::class, 'destroy'])->name('destroy'); // Diubah parameter
    });
    
    Route::name('kamar.')->group(function () {
        Route::get('/kamars', [AdminKamarController::class, 'index'])->name('index');
        Route::get('/kamars/create', [AdminKamarController::class, 'create'])->name('create');
        Route::post('/kamars', [AdminKamarController::class, 'store'])->name('store');
        Route::get('/kamars/{id}/edit', [AdminKamarController::class, 'edit'])->name('edit');
        Route::put('/kamars/{id}', [AdminKamarController::class, 'update'])->name('update');
        Route::delete('/kamars/{id}', [AdminKamarController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__ . '/auth.php';