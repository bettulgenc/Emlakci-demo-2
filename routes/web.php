<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/hakkimda', [PageController::class, 'about'])->name('about');
Route::get('/hizmetlerim', [PageController::class, 'services'])->name('services');

Route::get('/iletisim', [PageController::class, 'contact'])->name('contact');
Route::post('/iletisim', [PageController::class, 'sendContact'])
    ->middleware('throttle:5,1')
    ->name('contact.send');