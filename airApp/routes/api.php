<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAtmosphericDataController ;



Route::get('/location/user', [UserAtmosphericDataController::class , 'getUserPosition']);
Route::get('/atmospheric/status/user', [UserAtmosphericDataController::class , 'getDataAtmospheriqueWithUserPosition']);
Route::get('/atmospheric/previsions/user', [UserAtmosphericDataController::class , 'getDataAtmospheriquePrevision']);
