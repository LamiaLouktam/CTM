<?php

use Illuminate\Support\Facades\Route;

Route::get('/{any}', function () {
    return response()->json(['status' => 'success', 'message' => 'Welcome to PROVISOIR APPLICATION'], 200);
})->where('any', '.*');

require __DIR__.'/auth.php';
