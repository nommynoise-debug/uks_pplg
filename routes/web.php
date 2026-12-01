<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MedicineCategoryController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::delete('/students/bulk-destroy', [StudentController::class, 'bulkDestroy'])->name('students.bulk-destroy');
    Route::resource('students', StudentController::class);

    Route::post('/medicine-categories', [MedicineCategoryController::class, 'store'])->name('medicine-categories.store');
    Route::delete('/medicine-categories/{medicineCategory}', [MedicineCategoryController::class, 'destroy'])->name('medicine-categories.destroy');

    Route::delete('/medicines/bulk-destroy', [MedicineController::class, 'bulkDestroy'])->name('medicines.bulk-destroy');
    Route::resource('medicines', MedicineController::class);
    Route::delete('/visits/bulk-destroy', [VisitController::class, 'bulkDestroy'])->name('visits.bulk-destroy');
    Route::get('/visits/export/pdf', [VisitController::class, 'exportPdf'])->name('visits.export.pdf');
    Route::get('/visits/export/excel', [VisitController::class, 'exportExcel'])->name('visits.export.excel');
    Route::resource('visits', VisitController::class);
});

Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');

// Portal Siswa (Login pakai Nama + NIS)
Route::prefix('siswa')->name('student.')->group(function () {
    Route::get('/login', [StudentPortalController::class, 'showLogin'])->name('login');
    Route::post('/login', [StudentPortalController::class, 'login'])->name('login.attempt');

    Route::middleware('student.auth')->group(function () {
        Route::post('/logout', [StudentPortalController::class, 'logout'])->name('logout');
        Route::get('/', [StudentPortalController::class, 'dashboard'])->name('dashboard');
        Route::post('/lapor-sakit', [StudentPortalController::class, 'storeVisit'])->name('visits.store');
        Route::get('/obat', [StudentPortalController::class, 'medicines'])->name('medicines');
    });
});
