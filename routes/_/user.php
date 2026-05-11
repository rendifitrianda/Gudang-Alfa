<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\user\UserController;


Route::prefix('user')->controller(UserController::class)->group(function (){
   Route::get('/', 'index'); 
   Route::get('create', 'create');
   Route::post('/', 'store');
   Route::delete('{id}', 'destroy');
   Route::get('edit/{id}', 'edit')->name('user');
   Route::put('update/{id}', 'update')->name('user.update');
});