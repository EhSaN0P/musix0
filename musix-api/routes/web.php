<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});


Route::get('/admin', function () {
    return view('filament-panels::pages.page');
});

require __DIR__.'/auth.php';

