<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return redirect('/contacts');
});

Route::get('/contacts', function () {
    return view('contacts');
});

Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/register', [PageController::class, 'register']);
Route::get('/hello', [PageController::class, 'hello']);