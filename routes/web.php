<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'message' => 'Clean installation of Laravel 12 + Inertia + Vue 3 is successful!',
    ]);
});
