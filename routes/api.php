<?php

use App\Http\Controllers\AdScriptController;
use App\Http\Controllers\AdScriptResultController;
use App\Http\Controllers\UserController;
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


Route::middleware(['guest:sanctum'])->post('login', UserController::class);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('ad-script', [AdScriptController::class, 'store']);
});

Route::post('ad-script/{id}/result', [AdScriptResultController::class, 'receive'])
    ->name('ad-script.result');
