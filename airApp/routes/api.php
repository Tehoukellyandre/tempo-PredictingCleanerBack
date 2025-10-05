<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAtmosphericDataController ;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::post('/atmospheric/status/user', [UserAtmosphericDataController::class , 'getDataAtmospheriqueWithUserPosition']);
Route::get('/atmospheric/status/user', [UserAtmosphericDataController::class , 'getDataAtmospheriqueWithUserPosition2']);
