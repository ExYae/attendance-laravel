<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/attendance', function () {
    return "Attendance route OK!"; // tes dulu pakai teks
});

Route::post('/attendance/upload', [AttendanceController::class, 'upload'])->name('attendance.upload');








