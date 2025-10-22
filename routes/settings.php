<?php

use App\Http\Controllers\Api\Settings\MessageController;
use App\Http\Controllers\Api\Settings\PasswordController;
use App\Http\Controllers\Api\Settings\ProfileController;
use App\Http\Controllers\Api\Settings\TwoFactorController;
use App\Http\Controllers\Api\Settings\VideoConferenceController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('settings/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('settings/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('settings/two-factor', [TwoFactorController::class, 'show'])->name('two-factor.show');
    Route::post('settings/two-factor', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::get('settings/two-factor/qr-code', [TwoFactorController::class, 'qrCode'])->name('two-factor.qr-code');
    Route::get('settings/two-factor/recovery-codes', [TwoFactorController::class, 'recoveryCodes'])->name('two-factor.recovery-codes');
    Route::post('settings/two-factor/confirm', [TwoFactorController::class, 'confirm'])->name('two-factor.confirm');
    Route::post('settings/two-factor/regenerate', [TwoFactorController::class, 'regenerate'])->name('two-factor.regenerate');
    Route::delete('settings/two-factor', [TwoFactorController::class, 'disable'])->name('two-factor.disable');

    Route::get('settings/appearance', function () {
        return Inertia::render('settings/Appearance');
    })->name('appearance');

    // Messages routes
    Route::prefix('settings/messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/conversation/{userId}', [MessageController::class, 'conversation'])->name('conversation');
        Route::post('/', [MessageController::class, 'store'])->name('store');
        Route::get('/doctors', [MessageController::class, 'getDoctors'])->name('doctors');
        Route::post('/{id}/read', [MessageController::class, 'markAsRead'])->name('read');
        Route::get('/unread-count', [MessageController::class, 'unreadCount'])->name('unread-count');
    });

    // Video Conference routes
    Route::prefix('settings/video-conferences')->name('video-conferences.')->group(function () {
        Route::get('/', [VideoConferenceController::class, 'index'])->name('index');
        Route::post('/', [VideoConferenceController::class, 'store'])->name('store');
        Route::get('/upcoming', [VideoConferenceController::class, 'upcoming'])->name('upcoming');
        Route::get('/{id}', [VideoConferenceController::class, 'show'])->name('show');
        Route::get('/{id}/join', [VideoConferenceController::class, 'join'])->name('join');
        Route::post('/{id}/start', [VideoConferenceController::class, 'start'])->name('start');
        Route::post('/{id}/end', [VideoConferenceController::class, 'end'])->name('end');
        Route::post('/{id}/cancel', [VideoConferenceController::class, 'cancel'])->name('cancel');
    });
});
