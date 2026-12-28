<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/materials', 'materialsIndex')->name('materials.index');
    Route::get('/materials/create', 'materialCreate')->name('materials.create');
    Route::get('/materials/{id}', 'materialShow')->whereNumber('id')->name('materials.show');
    Route::get('/wanted', 'wantedIndex')->name('wanted.index');
    Route::get('/assistant', 'assistant')->name('assistant');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
