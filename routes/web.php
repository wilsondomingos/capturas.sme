<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('webcam', [App\Http\Controllers\WebcamController::class, 'index']);
Route:: get ( 'webcam' , [ App\Http\Controllers\WebcamController :: class , 'index' ]);  
Route::post('webcam', [App\Http\Controllers\WebcamController::class, 'store'])->name('webcam.capture');
Route:: post ( 'webcam' , [ App\Http\Controllers\WebcamController :: class , 'store' ])-> name ( 'webcam.capture' );