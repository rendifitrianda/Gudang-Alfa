<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('components', function () {
    return view('components/app');
});

include "_/user.php";


