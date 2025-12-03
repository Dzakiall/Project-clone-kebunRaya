<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\GallerieController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Frontend\TicketController as FrontendTicketController;
use App\Http\Controllers\Frontend\TransactionController as FrontendTransactionController;

// Public Routes
Route::get('/', function () {
    return view('home');
})->name('home');

// Route untuk halaman informasi
Route::get('/kabar-kebun', function () {
    return view('frontend.news');
})->name('news');

Route::get('/konservasi', function () {
    return view('frontend.conservation');
})->name('conservation');

Route::get('/tentang-kami', function () {
    return view('frontend.about');
})->name('about');

// Auth Routes
Route::get('/signup', function (){
    return view('signup');
})->name('signup')->middleware('isGuest');

Route::get('/login', function (){
    return view('login');
})->name('login')->middleware('isGuest');

Route::post('signup', [UserController::class, 'store'])->name('signup.store')->middleware('isGuest');
Route::post('login', [UserController::class, 'login'])->name('login.auth');
Route::post('logout', [UserController::class, 'logout'])->name('logout');


Route::get('/tickets', [FrontendTicketController::class, 'index'])->name('tickets.index');
Route::get('/tickets/{id}', [FrontendTicketController::class, 'show'])->name('tickets.show');

Route::middleware('auth')->group(function () {
    Route::post('/transactions', [FrontendTransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/history', [FrontendTransactionController::class, 'history'])->name('transactions.history');
    Route::get('/transactions/{id}/invoice', [FrontendTransactionController::class, 'invoice'])->name('transactions.invoice');
    Route::post('/transactions/{id}/upload', [FrontendTransactionController::class, 'uploadPayment'])->name('transactions.upload');
    Route::get('/transactions/{id}/download', [FrontendTransactionController::class, 'downloadTicket'])->name('transactions.download');
    Route::post('/transactions/{id}/cancel', [FrontendTransactionController::class, 'cancel'])->name('transactions.cancel');
});


Route::middleware(['auth', 'isAdmin'])->prefix('/admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function(){
        return view('admin.dashboard');
    })->name('dashboard');

    // Management Tiket (Admin)
    Route::prefix('/tickets')->name('tickets.')->group(function() {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/create', [TicketController::class, 'create'])->name('create');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [TicketController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TicketController::class, 'update'])->name('update');
        Route::delete('/{id}', [TicketController::class, 'destroy'])->name('delete');
        Route::get('/export', [TicketController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [TicketController::class, 'trash'])->name('trash');
        Route::post('/restore/{id}', [TicketController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [TicketController::class, 'forceDelete'])->name('force-delete');
    });

    // Management Transaksi (Admin)
    Route::prefix('/transactions')->name('transactions.')->group(function() {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::get('/{id}', [TransactionController::class, 'show'])->name('show');
        Route::put('/{id}/status', [TransactionController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{id}', [TransactionController::class, 'destroy'])->name('delete');
        Route::get('/export', [TransactionController::class, 'export'])->name('export');
    });

    // Management Tanaman
    Route::prefix('/plants')->name('plants.')->group(function() {
        Route::get('/', [PlantController::class, 'index'])->name('index');
        Route::get('/create', [PlantController::class, 'create'])->name('create');
        Route::post('/', [PlantController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PlantController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PlantController::class, 'update'])->name('update');
        Route::delete('/{id}', [PlantController::class, 'destroy'])->name('delete');
    });

    // Management Galeri
    Route::prefix('/galleries')->name('galleries.')->group(function(){
        Route::get('/', [GallerieController::class, 'index'])->name('index');
        Route::get('/create', [GallerieController::class, 'create'])->name('create');
        Route::post('/', [GallerieController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [GallerieController::class, 'edit'])->name('edit');
        Route::put('/{id}', [GallerieController::class, 'update'])->name('update');
        Route::delete('/{id}', [GallerieController::class, 'destroy'])->name('delete');
    });

});
