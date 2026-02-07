<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\LoansController;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookCopiesController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    // Auth Routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


 // Members
    Route::resource('members', MembersController::class);


    // Books
    Route::resource('books', BooksController::class);
    
    // Book Copies
    Route::post('book-copies', [BookCopiesController::class, 'store'])->name('book-copies.store');
    Route::patch('book-copies/{copy}/status', [BookCopiesController::class, 'updateStatus'])->name('book-copies.updateStatus');
    Route::delete('book-copies/{copy}', [BookCopiesController::class, 'destroy'])->name('book-copies.destroy');

    // Loans
        Route::resource('loans', LoansController::class)->only('index', 'create', 'store', 'show');
        Route::patch('loans/{loan}/return', [LoansController::class, 'returnBook'])->name('loans.return');
        Route::patch('fines/{fine}/pay', [LoansController::class, 'payFine'])->name('fines.pay');

         // Reports
    Route::get('/reports/active-loans', [ReportsController::class, 'activeLoans'])->name('reports.activeLoans');
    Route::get('/reports/member-history', [ReportsController::class, 'memberHistory'])->name('reports.memberHistory');
