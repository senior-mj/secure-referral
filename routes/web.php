<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReferralController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [ReferralController::class, 'index']);

Route::get('/simulate/{id}', [ReferralController::class, 'simulate']);