<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Middleware\ValidateLoginRequest;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['guest', 'throttle:login', ValidateLoginRequest::class]);
Route::get('/admin/login', function () {
    return view('admin.admin-login');
})->middleware('guest');
Route::post('/admin/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth', 'admin');
Route::get('/attendance', [AttendanceController::class, 'create'])
    ->middleware('auth');
Route::post('/attendance', [AttendanceController::class, 'stamp'])
    ->middleware('auth');