<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TestController;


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


Route::get('/users', [UserController::class, 'index']);
Route::get('/user-age-30', [UserController::class, 'showAge30']);
Route::get('/user-id-3', [UserController::class, 'showId3']);
Route::get('/create-user', [UserController::class, 'createUser']);
Route::get('/update-user', [UserController::class, 'updateUser']);
Route::get('/delete-old-users', [UserController::class, 'deleteOldUsers']);
Route::get('delete-user-3', [UserController::class, 'deleteUserById']);
Route::get('/delete-users-4-5-6', [UserController::class, 'deleteMultipleUsers']);
Route::get('/test-product', [UserController::class, 'testProduct']);
Route::get('/test-token', [UserController::class, 'token']);

Route::get('/test-article-guarded', [TestController::class, 'testArticleGuarded']);

Route::get('/test-product-crud', [TestController::class, 'testProductCrud']);
Route::get('/test-product-create', [TestController::class, 'testProductCreate']);
Route::get('/test-product-update', [TestController::class, 'testProductUpdate']);
Route::get('/test-product-delete', [TestController::class, 'testProductDelete']);
