<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/tracker', function(Request $request){
    $request->path();
    return "suivi temps";
})->name('suivi');
require __DIR__.'/settings.php';
