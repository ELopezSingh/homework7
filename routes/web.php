<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ActivityController;

Route::get('/', function () {
    return redirect()->route('subjects.index');
});

Route::resource('subjects', SubjectController::class);
Route::resource('activities', ActivityController::class);

Route::get('/', function () {
    return view('welcome');
});
