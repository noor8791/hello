<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get("login",[userController::class,"login"])->name("login");
Route::get("deshboard",[userController::class,"deshboard"])->name("deshboard");
Route::get("inner",[userController::class,"inner"])->name("inner");
Route::get("other/{id}",[userController::class,"other"])->name("other");
Route::get("loginchack",[userController::class,"loginchack"])->name("loginchack");
Route::get("logout",[userController::class,"logout"])->name("logout");
Route::get("postpage/{id}",[userController::class,"postpage"])->name("postpage");

