<?php

use App\Http\Controllers\ProductController;

use Illuminate\Support\Facades\Route;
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

Route::get('/', function () {
    return response()->json([
        'msg' => "Hello World"
    ]);
});
Route::middleware('throttle:3,1')->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::post('/register', 'register');
        Route::post('/login', 'login');
        
    });
});
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::get('/user', 'getUser');
        Route::get('/user/{id}', 'getUserById');
    });
    Route::controller(ProductController::class)->group(function(){
        Route::post('/addProduct', 'addProduct');
        Route::get('/product', 'getProduct');
        Route::get('/product/{id}', 'getProductById');
    });
});
