<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerPage;
use App\Http\Controllers\ControllerProcs;

require __DIR__.'/auth.php'; // Toujours en premier

// Tes pages normales ici
Route::view('/', 'welcome')->name('welcome');
Route::view('/home', 'pages.home')->name('home');
Route::view('/cadeaux', 'pages.cadeau',[ControllerPage::class,'cadeau'])->name('cadeau');
Route::get('/{page}', [ControllerPage::class, 'show'])
    ->middleware(['auth'])
    ->where('page', '^(?!login|register|logout|password|email).*$') // exclusion
    ->name('page.show');

