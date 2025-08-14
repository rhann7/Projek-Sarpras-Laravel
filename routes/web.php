<?php

use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\ReturningController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UsedController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebController;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Route;

Route::get('login', [UserController::class, 'auth'])->name('auth');
Route::post('login', [UserController::class, 'login'])->name('login');
Route::post('logout', [UserController::class, 'logout'])->name('logout');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('', [WebController::class, 'index'])->name('dashboard');

    Route::get('/notif-data', function () {
        $referer = request()->header('referer', '');
    
        $isBorrowingPage = str_contains($referer, '/borrowings');

        $pending = Borrowing::where('status', 'pending')->count();
        $overdue = Borrowing::where('status', 'approved')->where('returned_at', '<', now())->count();

        return response()->json([
            'notif_pending_borrowings' => $pending,
            'notif_overdue_borrowings' => $overdue,
            'is_on_borrowings_page'    => $isBorrowingPage
        ]);
    });

    Route::get('/export', [ExportController::class, 'index'])->name('exports.index');
    Route::get('/export/{type}', [ExportController::class, 'export'])->name('exports.download');

    Route::resource('users', UserController::class);

    Route::resource('categories', CategoryController::class);

    Route::resource('locations', LocationController::class);

    Route::resource('items', ItemController::class);

    Route::resource('units', UnitController::class);

    Route::resource('carts', CartController::class);
    Route::delete('carts/{cart}/remove-item/{cartItem}', [CartController::class, 'removeItem'])->name('carts.remove-item');
      
    Route::resource('borrowings', BorrowingController::class);
    Route::prefix('borrowings')->group(function () {
       Route::put('{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
       Route::put('{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject');
    });
      
    Route::resource('returnings', ReturningController::class);

    Route::resource('useds', UsedController::class);

    Route::get('logs', [LogController::class, 'index'])->name('logs.index');
});