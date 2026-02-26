<?php

use App\Components\Enums\Ability;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LogController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/admin/login', [AuthController::class, 'loginAsAdmin']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [UserController::class, 'user']);
    Route::group(['prefix' => 'users', 'middleware' => 'abilities:' . Ability::ADMIN_VIEW->value], static function() {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/{user}', [UserController::class, 'show']);
        Route::delete('/{user}', [UserController::class, 'delete']);
        Route::put('/{user}', [UserController::class, 'update']);
        Route::post('/change-password', [UserController::class, 'changePassword']);
    });

    Route::group(['prefix' => 'settings', 'middleware' => 'abilities:' . Ability::ADMIN_VIEW->value], static function() {
        Route::get('/', [SettingController::class, 'index']);
        Route::put('/{id}', [SettingController::class, 'update']);
        Route::get('/groups', [SettingController::class, 'groups']);
    });


    Route::group(['prefix' => 'logs', 'middleware' => 'abilities:' . Ability::ADMIN_VIEW->value], static function() {
        Route::get('/', [LogController::class, 'index']);
        Route::get('/{key}', [LogController::class, 'download']);
    });
});
