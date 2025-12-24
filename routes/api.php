<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseMaterialController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\SubmissionController;

// Course Material Routes
Route::post('/courses/{id}/materials/upload', [CourseMaterialController::class, 'upload']);
Route::get('/courses/{id}/materials', [CourseMaterialController::class, 'index']);
Route::get('/materials/{id}', [CourseMaterialController::class, 'show']);
Route::delete('/materials/{id}', [CourseMaterialController::class, 'destroy']);
Route::get('/materials/{id}/download', [CourseMaterialController::class, 'download']);

// Assignment Submission Routes
Route::post('/assignments/{id}/submit', [AssignmentController::class, 'submit']);
Route::get('/assignments/{id}/submissions', [AssignmentController::class, 'index']);
Route::get('/submissions/{id}', [AssignmentController::class, 'show']);
Route::post('/submissions/{id}/grade', [AssignmentController::class, 'grade']);
Route::get('/submissions/{id}/download', [AssignmentController::class, 'download']);
Route::delete('/submissions/{id}', [AssignmentController::class, 'destroy']);