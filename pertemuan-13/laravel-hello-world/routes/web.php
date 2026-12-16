<?php

use App\Http\Controllers\GreetingController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/helo', fn () => 'Hello World')->name('greeting.closure');
Route::get('/hello', [GreetingController::class, 'hello'])->name('greeting.controller');
Route::get('/halo', fn () => 'Halo, bro')->name('greeting.halo');
Route::get('/halo-juga', [GreetingController::class, 'reply'])->name('greeting.reply');
