<?php

// routes/web.php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccidentController;
use App\Http\Controllers\FineController;

// Existing routes
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/भारतीयमार्गसुरक्षाव्यवस्था', [AuthController::class, 'dashboard'])->name('भारतीयमार्गसुरक्षाव्यवस्था')->middleware('auth');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// New routes for sign-up
Route::get('/signup', [AuthController::class, 'showSignUpForm'])->name('signup');
Route::post('/signup', [AuthController::class, 'register']);


Route::get('/traffic-map', [AccidentController::class, 'showTrafficMap'])->name('traffic.map');

Route::get('/report-accident', [AccidentController::class, 'create'])->name('report.create');
Route::post('/report-accident', [AccidentController::class, 'store'])->name('report.store');

Route::get('/check-fine', [FineController::class, 'checkFineForm'])->name('fine.check');
Route::post('/check-fine', [FineController::class, 'checkFine'])->name('fine.check.submit');
Route::post('/pay-fine', [FineController::class, 'payFine'])->name('fine.pay');