<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use App\Http\Controllers\PlanController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/savePtd', [MapController::class, 'SavePtd']);
Route::post('/saveActualPlan', [MapController::class, 'saveActualPlan']);
Route::post('/getActualDetail/{ptd_id}', [MapController::class, 'GetActualDetail']);


Route::post('/ptd-plan-savePtd', [PlanController::class, 'SavePtd']);
Route::post('/ptd-plan-saveActualPlan', [PlanController::class, 'saveActualPlan']);
Route::post('/ptd-plan-getActualDetail/{ptd_id}', [PlanController::class, 'GetActualDetail']);