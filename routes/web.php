<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('web');
});

Route::get('/fitur', function () {
    return view('fitur');
});

