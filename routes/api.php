<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\BookingsController;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/member-registration', [AuthController::class, 'memberRegistration']);

Route::get('/users', [UsersController::class, 'getUsers']);
Route::get('/users/{id}', [UsersController::class, 'getUser']);
Route::post('/create-users', [UsersController::class, 'createUser']);
Route::put('/update-users/{id}', [UsersController::class, 'updateUser']);
Route::delete('/delete-users/{id}', [UsersController::class, 'deleteUser']);


//Bookings routes
Route::get('/bookings', [BookingsController::class, 'getAllBookings']);