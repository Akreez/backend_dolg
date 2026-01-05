<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\SignInController;
use App\Http\Controllers\api\ProfileController;

Route::post('/register', [SignInController::class, 'register']);
Route::post('/login', [SignInController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [SignInController::class, 'logout']);

Route::middleware('auth:sanctum')->get('/getprofile', [ProfileController::class, 'getProfile']);
Route::middleware('auth:sanctum')->patch('/setprofile', [ProfileController::class, 'setProfile']);
Route::middleware('auth:sanctum')->patch('/changepassword', [ProfileController::class, 'changePassword']);
Route::middleware('auth:sanctum')->delete('/destroyaccount', [ProfileController::class, 'destroyAccount']);

