<?php

use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;
use App\Models\Staff;

Route::get('/', function () {
    return view('home');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/staff/total', function() {
    return response()->json(['total' => Staff::count()]);
});

// Route untuk Staff (CRUD)
Route::get('/staff', [StaffController::class, 'index']);
Route::get('/staff/create', [StaffController::class, 'create']);
Route::post('/staff/store', [StaffController::class, 'store']);
Route::get('/staff/{id}/edit', [StaffController::class, 'edit']);
Route::put('/staff/{id}', [StaffController::class, 'update']);
Route::delete('/staff/{id}', [StaffController::class, 'destroy']);