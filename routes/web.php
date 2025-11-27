<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;

Route::get('/', function () {
    return redirect('/admin/login');
});

Route::get('/form/{slug}', [FormController::class, 'createForEvent']);
Route::post('/form/{slug}', [FormController::class, 'storeForEvent']);
