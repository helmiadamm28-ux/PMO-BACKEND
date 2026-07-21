<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\User\UserAuthController;
use App\Http\Controllers\API\User\UserCategoriesController;
use App\Http\Controllers\API\Admin\AdminAuthController;
use App\Http\Controllers\API\Admin\AdminBorrowingController;
use App\Http\Controllers\API\User\UserBookController;
use App\Http\Controllers\API\User\UserBorrowingController;
use App\Http\Controllers\API\User\UserNotificationController;
use App\Http\Controllers\API\User\RiwayatPinjamController;
use App\Http\Controllers\API\Admin\AdminBookController;
use App\Http\Controllers\API\Admin\AdminBookshelfController;
use App\Http\Controllers\API\Admin\AdminCategoryController;
use App\Http\Controllers\API\Admin\AdminMemberController;
use App\Http\Controllers\API\Admin\AdminExtensionController;
use App\Http\Controllers\API\Admin\AdminUserController;
use App\Http\Controllers\API\Admin\AdminReturnController;
use App\Http\Controllers\API\Admin\AdminNotificationController;
use App\Http\Controllers\API\Admin\AdminDashboardController;

Route::prefix('user')->group(function () {
    Route::post('/register', [UserAuthController::class, 'register']);
    Route::post('/login', [UserAuthController::class, 'login']);
    Route::get('/categories', [UserCategoriesController::class, 'daftarKategori']);
    Route::get('/books', [UserBookController::class, 'koleksiBuku']);
    Route::get('/books/newly-added', [UserBookController::class, 'getNewlyAddedBooks']);
    Route::get('/books/popular', [UserBookController::class, 'getPopularBooks']);
    Route::get('/books/recommendations', [UserBookController::class, 'getRecommendedBooks']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [UserAuthController::class, 'logout']);
        Route::post('/borrowings', [UserBorrowingController::class, 'pinjamBuku']);
        Route::get('/notifications', [UserNotificationController::class, 'daftarNotifikasi']);
        Route::get('/riwayat-pinjam', [RiwayatPinjamController::class, 'index']);
    });
});

Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::get('/borrowings', [AdminBorrowingController::class, 'index']);
    Route::get('/borrowings/{id}', [AdminBorrowingController::class, 'show']);
    Route::post('/borrowings/{id}/verify', [AdminBorrowingController::class, 'verifikasiPeminjaman']);
    Route::post('/borrowings/{id}/verify', [AdminBorrowingController::class, 'verifikasiPeminjaman']);
    Route::post('/borrowings/{id}/reject', [AdminBorrowingController::class, 'tolakPeminjaman']);
    Route::get('/books', [AdminBookController::class, 'index']);
    Route::post('/books', [AdminBookController::class, 'store']);
    Route::post('/bookshelves', [AdminBookshelfController::class, 'store']);
    Route::get('/categories', [AdminCategoryController::class, 'index']);
    Route::post('/categories', [AdminCategoryController::class, 'store']);
    Route::get('/members', [AdminMemberController::class, 'index']);
    Route::get('/members/{id}', [AdminMemberController::class, 'show']);
    Route::get('/extensions', [AdminExtensionController::class, 'index']);
    Route::get('/extensions/{id}', [AdminExtensionController::class, 'show']);
    Route::post('/extensions/{id}/verify', [AdminExtensionController::class, 'verify']);
    Route::post('/users/admin', [AdminUserController::class, 'storeAdmin']);
    Route::get('/returns', [AdminReturnController::class, 'index']);
    Route::get('/returns/{id}', [AdminReturnController::class, 'show']);
    Route::post('/returns/{id}/pay-fine', [AdminReturnController::class, 'payFine']);
    Route::post('/returns/{id}/process', [AdminReturnController::class, 'processReturn']);
    Route::get('/notifications', [AdminNotificationController::class, 'index']);
    Route::post('/notifications/mark-read', [AdminNotificationController::class, 'markAllAsRead']);
    Route::get('/dashboard/summary', [AdminDashboardController::class, 'getSummary']);
    Route::post('/logout', [AdminDashboardController::class, 'logout']);
});