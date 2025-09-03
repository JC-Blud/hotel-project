<?php
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/schedules', function () {
    return view('pages.detail-film');
})->name('schedules.detail');

Route::get('/signup', function () {
    return view('signup');
})->name('signup');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/signup', [UserController::class, 'store'])
->name('signup.store');
