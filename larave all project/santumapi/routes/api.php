<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register',[UserController::class, 'registerUser']);
Route::post('/login',[UserController::class, 'loginUser']);
Route::middleware('auth:sanctum')->group(function(){
    
    Route::post('/logout',[UserController::class, 'logout']);
    Route::post('/newpost',[PostController::class, 'createPost']);
    Route::get('/show',[PostController::class, 'show']);
    Route::get('/show/edit/{id}',[PostController::class, 'showEdit']);
    Route::post('/update/{id}',[PostController::class, 'update']);
    Route::delete('/delete/{id}',[PostController::class, 'delete']);
    
});


