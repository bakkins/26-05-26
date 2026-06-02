<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BorrowingController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\ReaderController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('books/search', [BookController::class, 'search']);
    Route::apiResource('books', BookController::class);
    Route::apiResource('readers', ReaderController::class);
    Route::apiResource('borrowings', BorrowingController::class)->except(['store']);

    Route::post('borrowings/borrow', [BorrowingController::class, 'borrow']);
    Route::put('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook']);

    Route::get('book-logs', [BookController::class, 'logs']);
    Route::get('overdue-borrowings', [BorrowingController::class, 'overdue']);

    Route::apiResource('comments', CommentController::class);
});
