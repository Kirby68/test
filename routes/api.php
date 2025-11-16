<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\ActivityController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(['prefix'=> ''], function () {
     Route::get('/organizations', [OrganizationController::class, 'index']);
    Route::get('/organizations/{id}', [OrganizationController::class, 'show']);
    Route::get('/organizations/building/{buildingId}', [OrganizationController::class, 'byBuilding']);
    Route::get('/organizations/activity/{activityId}', [OrganizationController::class, 'byActivity']);
    Route::get('/organizations/search/name', [OrganizationController::class, 'searchByName']);
    Route::get('/organizations/search/activity', [OrganizationController::class, 'searchByActivity']);
    Route::get('/organizations/radius', [OrganizationController::class, 'byRadius']);
    Route::get('/organizations/rectangle', [OrganizationController::class, 'byRectangle']);
    
    // Buildings
    Route::get('/buildings', [BuildingController::class, 'index']);
    
    // Activities
    Route::get('/activities', [ActivityController::class, 'index']);
});