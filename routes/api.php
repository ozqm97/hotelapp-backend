<?php

use App\Http\Controllers\ReCaptchaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/validate-recaptcha', [ReCaptchaController::class, 'validateToken']);

Route::post('/validate-recaptcha-v2', [ReCaptchaController::class, 'validateToken2']);
