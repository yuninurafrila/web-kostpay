<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('web');
});

Route::get('/fitur', function () {
    return view('fitur');
});

Route::get('/download-apk', function () {
    $path = storage_path('app/public/apk/kostpay.apk');

    if (!file_exists($path)) {
        abort(404, 'File APK tidak ditemukan.');
    }

    return response()->download($path, 'KostPay.apk');
});