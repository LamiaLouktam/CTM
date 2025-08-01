<?php

use App\Http\Controllers\PdfController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ChangePasswordController;


// Auth route (public)
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'store']);

Route::middleware(['check.token.expiration', 'auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return new \App\Http\Resources\UserResource($request->user());
    });


    Route::post('/logout', [\App\Http\Controllers\Auth\LogoutController::class, 'store']);

    Route::apiResource('users', \App\Http\Controllers\UserController::class)->except(['show', 'destroy']);

    Route::patch('users/{user}/set-is-active', [\App\Http\Controllers\UserController::class, 'setIsActive']);
    Route::post('users/{user}/set-is-admin', [\App\Http\Controllers\UserController::class, 'setIsAdmin']);

    Route::post('/change-password', [ChangePasswordController::class, 'update']);
    // Permissions
    Route::apiResource('permissions', PermissionController::class);

    // Customers
    Route::apiResource('customers', CustomerController::class);
    Route::patch('/customers/{id}/toggle-active', [CustomerController::class, 'toggleActive']);

    // Products
    Route::apiResource('products', ProductController::class);

    // Sites
    Route::apiResource('sites', SiteController::class);

    // Vehicles
    Route::apiResource('vehicles', VehicleController::class);
    Route::patch('/vehicles/{id}/toggle-active', [VehicleController::class, 'toggleActive']);

    // Drivers
    Route::apiResource('drivers', DriverController::class);
    Route::patch('/drivers/{id}/toggle-active', [DriverController::class, 'toggleActive']);

    // Deliveries
    Route::apiResource('deliveries', DeliveryController::class)->except(['show', 'store']);
    Route::get('/deliveries/{dlv}', [DeliveryController::class, 'show']);
    Route::post('/deliveries', [DeliveryController::class, 'store']);
    Route::post('deliveries/{delivery}/products', [DeliveryController::class, 'addProducts']);
    Route::post('/deliveries/validate/{id}', [DeliveryController::class, 'validateDelivery']);
    Route::post('/deliveries/print/{id}', [DeliveryController::class, 'printDelivery']);

    Route::middleware('auth:sanctum')->get('/pdf/bon-livraison/{id}', [PdfController::class, 'generate']);


});
