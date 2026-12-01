<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\bookReports;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [BookController::class, 'index']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/books-report', [bookReports::class, 'index'])->name('books.reports.index');
    Route::get('/books-report/pdf', [bookReports::class, 'exportpdf'])->name('books.reports.pdf');
    Route::get('/books-report/csv', [bookReports::class, 'exportcsv'])->name('books.reports.csv');
    Route::resource('books', BookController::class);
    
});

require __DIR__.'/auth.php';
