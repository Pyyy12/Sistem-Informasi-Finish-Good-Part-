<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FgChildPartController;

Route::get('/', function () {
    return redirect()->route('fg-childpart.index');
});

Route::resource('fg-childpart', FgChildPartController::class);