<?php

use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\PaymentController;

Route::get('/', [ScheduleController::class, 'home'])->name('home');
Route::get('/transaksi/{schedule}', [PaymentController::class, 'create'])->name('transaksi.create');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/signup', [UserController::class, 'register'])->name('register.signup');
Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function() {
    Route::get('/dashboard',function() {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::prefix('tickets')->name('tickets.')->group(function() {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/create', [TicketController::class, 'create'])->name('create');
        Route::post('/store', [TicketController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [TicketController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [TicketController::class, 'update'])->name('update');
        Route::patch('/nonaktif/{id}', [TicketController::class, 'nonaktif'])->name('nonaktif');
        Route::patch('/aktif/{id}', [TicketController::class, 'aktif'])->name('aktif');
        Route::delete('/delete/{id}', [TicketController::class, 'destroy'])->name('delete');
        Route::get('/export', [TicketController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [TicketController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [TicketController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [TicketController::class, 'deletePermanent'])->name('delete_permanent');
    });

    Route::prefix('users')->name('users.')->group(function() {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
    });
});


Route::middleware('isStaff')->prefix('/staff')->name('staff.')->group(function() {
    Route::get('/dashboard',function() {
        return view('staff.dashboard');
    })->name('dashboard');
    Route::prefix('/schedules')->name('schedules.')->group(function (){
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::get('/create', [ScheduleController::class, 'create'])->name('create');
        Route::post('/store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');
        Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [ScheduleController::class, 'exportExcel'])->name('export');
    });
});

Route::middleware('isUser')->group(function () {
    Route::prefix('/payments')->name('payments.')->group(function() {
    Route::post('/checkout/{schedule}', [PaymentController::class, 'checkout'])->name('checkout');
    Route::get('/qrcode/{id}', [PaymentController::class, 'qrcode'])->name('qrcode');
    Route::get('/qrcode/pdf/{id}', [PaymentController::class, 'exportPdf'])->name('qrcode.pdf');
    Route::post('/checkout/{id}/process', [PaymentController::class, 'processPayment'])->name('process');

    });
});

