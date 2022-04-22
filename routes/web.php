<?php

use App\Http\Controllers\AuthorBookController;
use Illuminate\Support\Facades\Redirect;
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

Route::get('/', [AuthorBookController::class, 'index']);
Route::get('form', [AuthorBookController::class, 'index']);
Route::get('view', [AuthorBookController::class, 'view']);
Route::post('store', [AuthorBookController::class, 'store']);
