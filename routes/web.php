<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController;
Route::get('/', function () {
return view('welcome'); // Route langsung Views tanpa controller
});
Route::resource('kontaks', KontakController::class);