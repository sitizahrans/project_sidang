<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\WorkOrderController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('login');
});
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::get('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

Route::middleware(['auth'])->group(function () {
    // Tambahkan semua route yang memerlukan autentikasi di sini
//dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('home.dashboard');
//user
Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
Route::get('/user/hapus/{id}', [UserController::class, 'destroy'])->name('user.destroy');
//work order
Route::get('/work-order', [WorkOrderController::class, 'index'])->name('work-order.index');
Route::get('/work-order/create', [WorkOrderController::class, 'create'])->name('work-order.create');
Route::post('/work-order/store', [WorkOrderController::class, 'store'])->name('work-order.store');
Route::get('/work-order/edit/{id}', [WorkOrderController::class, 'edit'])->name('work-order.edit');
Route::put('/work-order/update/{id}', [WorkOrderController::class, 'update'])->name('work-order.update');
Route::get('/work-order/hapus/{id}', [WorkOrderController::class, 'destroy'])->name('work-order.destroy');
Route::get('/work-order/cetak/{id}', [WorkOrderController::class, 'cetak'])->name('work-order.cetak');
//customer
Route::get('/customer', [CustomerController::class, 'index'])->name('customer.index');
Route::get('/customer/create', [CustomerController::class, 'create'])->name('customer.create');
Route::post('/customer/store', [CustomerController::class, 'store'])->name('customer.store');
Route::get('/customer/edit/{id}', [CustomerController::class, 'edit'])->name('customer.edit');
Route::put('/customer/update/{id}', [CustomerController::class, 'update'])->name('customer.update');
Route::get('/customer/hapus/{id}', [CustomerController::class, 'destroy'])->name('customer.destroy');
//teknisi
Route::get('/teknisi', [TeknisiController::class, 'index'])->name('teknisi.index');
Route::get('/teknisi/create', [TeknisiController::class, 'create'])->name('teknisi.create');
Route::post('/teknisi/store', [TeknisiController::class, 'store'])->name('teknisi.store');
Route::get('/teknisi/edit/{id}', [TeknisiController::class, 'edit'])->name('teknisi.edit');
Route::put('/teknisi/update/{id}', [TeknisiController::class, 'update'])->name('teknisi.update');
Route::get('/teknisi/hapus/{id}', [TeknisiController::class, 'destroy'])->name('teknisi.destroy');
});
