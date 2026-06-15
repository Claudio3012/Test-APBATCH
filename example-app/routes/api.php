<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserLoginController;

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

Route::post('/inputUserlogin', [UserLoginController::class, 'inputUserlogin']);
Route::put('/updateUserlogin/{kduser}', [UserLoginController::class, 'updateUserlogin']);
Route::delete('/deleteUserlogin/{kduser}', [UserLoginController::class, 'deleteUserlogin']);
Route::get('/getUserlogin', [UserLoginController::class, 'getAllUserlogin']);
Route::get('/getUserlogin/{kduser}', [UserLoginController::class, 'getUserlogin']);
Route::post('/login', [UserLoginController::class, 'login']);