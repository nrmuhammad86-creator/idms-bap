<?php

use App\Http\Controllers\BapDocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BapDocumentController::class, 'index'])->name('bap.index');
Route::post('/bap', [BapDocumentController::class, 'store'])->name('bap.store');
Route::get('/bap/{bapDocument}', [BapDocumentController::class, 'show'])->name('bap.show');
Route::post('/bap/{bapDocument}/verify', [BapDocumentController::class, 'verifyChecklist'])->name('bap.verify');
Route::delete('/bap/{bapDocument}', [BapDocumentController::class, 'destroy'])->name('bap.destroy');