<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/ceklogin', [AuthController::class, 'cekLogin']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/getkategori', [CategoryController::class, 'index']);
Route::get('/getbymonth', [ReportController::class, 'getByMonth']);
Route::get('/getbystatus', [ReportController::class, 'getByStatus']);

Route::middleware('api.token')->group(function () {
    Route::post('/getrepots', [ReportController::class, 'getReports']);
    Route::post('/getrepot', [ReportController::class, 'getReportDetail']);
    Route::post('/addreport', [ReportController::class, 'store']);
    Route::put('/updatereport', [ReportController::class, 'update']);
    Route::delete('/deletereport', [ReportController::class, 'destroy']);
});
