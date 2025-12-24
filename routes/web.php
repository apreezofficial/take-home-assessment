<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseMaterialController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\SubmissionController;

// Course Material Routes
Route::prefix('courses')->group(function () {
    Route::post('{id}/materials/upload', [CourseMaterialController::class, 'upload'])->name('courses.materials.upload');
    Route::get('{id}/materials', [CourseMaterialController::class, 'index'])->name('courses.materials.index');
    Route::get('materials/{id}', [CourseMaterialController::class, 'show'])->name('courses.materials.show');
    Route::delete('materials/{id}', [CourseMaterialController::class, 'destroy'])->name('courses.materials.destroy');
    Route::get('materials/{id}/download', [CourseMaterialController::class, 'download'])->name('courses.materials.download');
});

// Assignment Routes
Route::prefix('assignments')->group(function () {
    Route::post('{id}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::get('{id}/submissions', [AssignmentController::class, 'index'])->name('assignments.submissions.index');
    Route::get('submissions/{id}', [AssignmentController::class, 'show'])->name('assignments.submissions.show');
    Route::post('submissions/{id}/grade', [AssignmentController::class, 'grade'])->name('assignments.submissions.grade');
    Route::get('submissions/{id}/download', [AssignmentController::class, 'download'])->name('assignments.submissions.download');
    Route::delete('submissions/{id}', [AssignmentController::class, 'destroy'])->name('assignments.submissions.destroy');
});

// Submission Routes
Route::prefix('submissions')->group(function () {
    Route::get('{id}', [SubmissionController::class, 'show'])->name('submissions.show');
});