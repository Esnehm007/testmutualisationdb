<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::resource('students', StudentController::class);

// Routes pour les documents
Route::get('/students/{student}/add-document', [StudentController::class, 'showAddDocumentForm'])
    ->name('students.add-document.form');
Route::post('/students/{student}/add-document', [StudentController::class, 'addDocument'])
    ->name('students.add-document');
Route::delete('/students/{student}/documents/{document}', [StudentController::class, 'deleteDocument'])
    ->name('students.delete-document');