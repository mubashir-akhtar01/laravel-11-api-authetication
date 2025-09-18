<?php

use App\Http\Controllers\API\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function(){
    Route::post('register', 'register');
    Route::post('login', 'login');
    Route::post('forgot', 'forgot');
    Route::post('reset','reset')->name('password.reset');
    Route::get('login', function (){
        return response()->json([
            "success" => False,
            "message" => "Unauthenticated."
        ],401);
    })->name('login');

    Route::get('/email/verify/{id}/{hash}', 'verify')
        ->middleware(['signed'])
        ->name('verification.verify');

    Route::post('/email/resend', 'resend')
        ->middleware(['auth:sanctum'])
        ->name('verification.send');

});

Route::middleware(['auth:sanctum', 'verified'])->group(function(){
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
});


