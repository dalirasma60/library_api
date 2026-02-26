<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Hall\HallController;
use App\Http\Controllers\Storage\StorageController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Staff\StaffController;
use App\Http\Controllers\Lecture\LectureController;
use App\Http\Controllers\Loan\LoanController;
use App\Http\Controllers\Loan\LoanStatusController;

Route::prefix('halls')->group(function () {
    Route::get('/', [HallController::class, 'index']);
    Route::post('/store', [HallController::class, 'store']);
    Route::get('/{hall}', [HallController::class, 'show']);
    Route::put('/{hall}', [HallController::class, 'update']);
    Route::delete('/{hall}', [HallController::class, 'destroy']);
});

Route::prefix('storages')->group(function () {
    Route::get('/', [StorageController::class, 'index']);
    Route::post('/store', [StorageController::class, 'store']);
    Route::get('/{storage}', [StorageController::class, 'show']);
    Route::put('/{storage}', [StorageController::class, 'update']);
    Route::delete('/{storage}', [StorageController::class, 'destroy']);
});

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::post('/store', [CategoryController::class, 'store']);
    Route::get('/{category}', [CategoryController::class, 'show']);
    Route::put('/{category}', [CategoryController::class, 'update']);
    Route::delete('/{category}', [CategoryController::class, 'destroy']);
});

Route::prefix('members')->group(function () {
    Route::get('/', [MemberController::class, 'index']);
    Route::post('/store', [MemberController::class, 'store']);
    Route::get('/{member}', [MemberController::class, 'show']);
    Route::put('/{member}', [MemberController::class, 'update']);
    Route::delete('/{member}', [MemberController::class, 'destroy']);
});

Route::prefix('staffs')->group(function () {
    Route::get('/', [StaffController::class, 'index']);
    Route::post('/store', [StaffController::class, 'store']);
    Route::get('/{staff}', [StaffController::class, 'show']);
    Route::put('/{staff}', [StaffController::class, 'update']);
    Route::delete('/{staff}', [StaffController::class, 'destroy']);
});

Route::prefix('lectures')->group(function () {
    Route::get('/', [LectureController::class, 'index']);
    Route::post('/store', [LectureController::class, 'store']);
    Route::get('/{lecture}', [LectureController::class, 'show']);
    Route::put('/{lecture}', [LectureController::class, 'update']);
    Route::delete('/{lecture}', [LectureController::class, 'destroy']);
});


Route::prefix('loan-statuses')->group(function () {
    Route::get('/', [LoanStatusController::class, 'index']);
});

Route::prefix('loans')->group(function () {
    Route::get('/', [LoanController::class, 'index']);
    Route::post('/store', [LoanController::class, 'store']);
    Route::get('/{loan}', [LoanController::class, 'show']);
    Route::put('/{loan}', [LoanController::class, 'update']);
    Route::delete('/{loan}', [LoanController::class, 'destroy']);

    Route::put('/{loan}/return', [LoanController::class, 'returnLoan']);
});