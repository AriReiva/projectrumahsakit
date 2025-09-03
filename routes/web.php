<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokterControllers; 
use App\Http\Controllers\OtpController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AkunController;

Route::resource('akun', AkunController::class);

// Kunjungan (User request, Operator proses, Dokter lihat)
Route::resource('kunjungan', KunjunganController::class)->middleware('auth');

// Pemeriksaan (dokter isi riwayat & hasil)
Route::middleware(['auth'])->group(function () {
    Route::get('/pemeriksaan/create/{kunjungan_id}', [PemeriksaanController::class, 'create'])->name('pemeriksaan.create');
    Route::post('/pemeriksaan/store', [PemeriksaanController::class, 'store'])->name('pemeriksaan.store');
});

Route::get('/dokters/by-spesialisasi/{spesialisasi}', [KunjunganController::class, 'getDoktersBySpesialisasi']);


// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return view('welcome');
})->middleware('auth');


Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth'])->group(function(){
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
});



Route::resource('dokter', DokterControllers::class);

Route::resource('ruangan', RuanganController::class);

Route::resource('pasiens', PasienController::class);

// web.php
// Route::get('/dokters/by-spesialisasi/{spesialisasi}', [PasienController::class, 'getDoktersBySpesialisasi']);


Route::get('/reset-password-otp', [OtpController::class, 'showResetForm'])->name('password.reset.otp.form');
Route::get('/forgot-password', [OtpController::class, 'showRequestForm'])->name('otp.form.request');
Route::post('/forgot-password', [OtpController::class, 'sendOtp'])->name('otp.send');
Route::get('/verify-otp', [OtpController::class, 'showVerifyForm'])->name('otp.form.verify');
Route::post('/verify-otp', [OtpController::class, 'verifyOtp'])->name('otp.form.verify.submit');
Route::get('/reset-password-otp', [OtpController::class, 'showResetForm'])->name('password.reset.otp.form');
Route::post('/reset-password', [OtpController::class, 'resetPassword'])->name('otp.reset');

Route::get('/login',[LoginController::class,'login'])->name('login');
Route::post('actionlogin',[LoginController::class,'actionlogin'])->name('actionlogin');
Route::get('home',[DokterControllers::class,'index'])->name('dokter')->middleware('auth');
Route::get('actionlogout',[LoginController::class,'actionlogout'])->name('actionlogout')->middleware('auth');
Route::get('/register', [LoginController::class, 'register'])->name('register');
Route::post('/register', [LoginController::class, 'actionregister'])->name('actionregister');

Route::post('/upload-foto', [LoginController::class, 'uploadFoto'])->name('upload.foto')->middleware('auth');