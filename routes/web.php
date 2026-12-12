<?php

use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\RecordController;
use App\Http\Controllers\Admin\SourceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'map'])->name('map');
Route::get('/r/{uuid}', [PageController::class, 'show'])->name('record.show');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/lang/{locale}', [PageController::class, 'lang'])->name('lang');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Επιβεβαίωση email
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', fn () => view('auth.verify'))->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $r) {
        $r->fulfill();

        return redirect('/admin');
    })->middleware('signed')->name('verification.verify');
    Route::post('/email/resend', function (Request $r) {
        $r->user()->sendEmailVerificationNotification();

        return back()->with('ok', __('Στάλθηκε νέο email επιβεβαίωσης.'));
    })->middleware('throttle:3,1')->name('verification.send');
    Route::get('/account/export', [AuthController::class, 'exportData'])->name('account.export');
});

Route::middleware(['auth', 'verified', 'role:admin,curator,researcher'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.records.index'))->name('home');
    Route::get('/records', [RecordController::class, 'index'])->name('records.index');
    Route::get('/records/new/{type}', [RecordController::class, 'create'])->name('records.create');
    Route::post('/records/new/{type}', [RecordController::class, 'store'])->name('records.store');
    Route::get('/records/{record}/edit', [RecordController::class, 'edit'])->name('records.edit');
    Route::put('/records/{record}', [RecordController::class, 'update'])->name('records.update');
    Route::post('/records/{record}/status/{to}', [RecordController::class, 'transition'])->name('records.transition');
    Route::delete('/records/{record}', [RecordController::class, 'withdraw'])->name('records.withdraw');

    Route::get('/sources', [SourceController::class, 'index'])->name('sources');
    Route::post('/sources', [SourceController::class, 'store'])->name('sources.store');

    Route::get('/import', [ImportController::class, 'form'])->name('import');
    Route::get('/import/template', [ImportController::class, 'template'])->name('import.template');
    Route::post('/import', [ImportController::class, 'run'])->name('import.run');

    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    });
});
