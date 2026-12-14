<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});



Route::prefix('App')->group(function () {
    Route::post('api_login',[AppController::class,'api_login']);
    Route::post('api_reset_password',[AppController::class,'api_reset_password']);
    Route::post('api_create_account',[AppController::class,'api_create_account']);
    Route::post('api_load_menus',[AppController::class,'api_load_menus']);
    Route::post('api_basic_statics',[AppController::class,'api_basic_statics']);
    Route::post('digitalclass/manage/header',[AppController::class,'manageheaderhome']);
    Route::post('digitalclass/manage/aboutus',[AppController::class,'managehhomeabout']);
    Route::post('digitalclass/manage/homechooseus',[AppController::class,'homechooseus']);
    Route::post('digitalclass/manage/datacounter',[AppController::class,'homedatacounter']);
    Route::post('digitalclass/manage/homemission',[AppController::class,'homemission']);
    Route::post('digitalclass/manage/homewatch',[AppController::class,'homewatch']);

});