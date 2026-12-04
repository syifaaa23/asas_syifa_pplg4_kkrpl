
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// HALAMAN LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// HALAMAN SETELAH LOGIN
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect('/dashboard');
    });

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::get('/guru', function () {
        return view('guru');
    });

    Route::get('/about', function () {
        return view('about');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
