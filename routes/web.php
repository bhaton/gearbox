<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Halaman Publik)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{id}', [CatalogController::class, 'show'])->name('catalog.show');

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Common Routes
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', fn () => redirect()->route('home'));

/*
|--------------------------------------------------------------------------
| Customer Protected Routes (Role: customer)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/penyewaan-saya', [RentalController::class, 'index'])->name('rentals.index');
    Route::post('/sewa/{equipment}', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Admin Protected Routes (Role: admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Peralatan (CRUD)
    Route::resource('equipments', AdminEquipmentController::class)->except(['show']);

    // Manajemen Kategori (CRUD)
    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    // Manajemen Penyewaan (Approval, Reject, Return)
    Route::get('/penyewaan', [AdminRentalController::class, 'index'])->name('rentals.index');
    Route::patch('/penyewaan/{rental}/approve', [AdminRentalController::class, 'approve'])->name('rentals.approve');
    Route::patch('/penyewaan/{rental}/reject', [AdminRentalController::class, 'reject'])->name('rentals.reject');
    Route::patch('/penyewaan/{rental}/return', [AdminRentalController::class, 'returnEquipment'])->name('rentals.return');

    // Laporan Penyewaan & Cetak
    Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
});
