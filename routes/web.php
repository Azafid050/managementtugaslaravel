<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware('isLogin')->group(function(){
// login
Route::get('login',[AuthController::class, 'login'])->name('login');
Route::post('login',[AuthController::class, 'loginProses'])->name('loginProses');
});



//logout
Route::get('logout',[AuthController::class, 'logout'])->name('logout');

Route::middleware('checklogin')->group(function(){

// dashboard
Route::get('dashboard',[DashboardController::class, 'index'])->name('dashboard');
Route::get('tugas',[TugasController::class, 'index'])->name('tugas');
Route::get('tugas/pdf',[TugasController::class, 'pdf'])->name('tugasPdf');

// Admin
Route::middleware('isAdmin')->group(function(){
    // user admin
    Route::get('user',[UserController::class, 'index'])->name('user');
    // Pembuatan dan menyimpan data
    Route::get('user/create',[UserController::class, 'create'])->name('userCreate');
    Route::post('user/store',[UserController::class, 'store'])->name('userStore');
    // Pengeditan dan memperbarui data yang telah di edit
    Route::get('user/edit/{id}',[UserController::class, 'edit'])->name('userEdit');
    Route::post('user/update/{id}',[UserController::class, 'update'])->name('userUpdate');
    // Penghapusan data yang sudah tersimpan
    Route::delete('user/destroy/{id}',[UserController::class, 'destroy'])->name('userDestroy');
    // Excel
    Route::get('user/excel',[UserController::class, 'excel'])->name('userExcel');
    // Pdf
    Route::get('user/pdf',[UserController::class, 'pdf'])->name('userPdf');

    // tugas
    Route::get('tugas/create',[TugasController::class, 'create'])->name('tugasCreate');
    Route::post('tugas/store',[TugasController::class, 'store'])->name('tugasStore');
    Route::get('tugas/edit/{id}',[TugasController::class, 'edit'])->name('tugasEdit');
    Route::post('tugas/update/{id}',[TugasController::class, 'update'])->name('tugasUpdate');
    Route::delete('tugas/destroy/{id}',[TugasController::class, 'destroy'])->name('tugasDestroy');
    Route::get('tugas/excel',[TugasController::class, 'excel'])->name('tugasExcel');
    
});


});



