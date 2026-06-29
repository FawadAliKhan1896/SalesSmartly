<?php

use Illuminate\Support\Facades\Route;

use Inertia\Inertia;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\TemplatesController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WhatsappAccountController;
use App\Http\Controllers\Auth\PasswordController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/{conversation}/send', [ChatController::class, 'sendMessage'])->name('chat.sendMessage');
    Route::get('/contacts', [ContactsController::class, 'index'])->name('contacts.index');
    Route::post('/contacts', [ContactsController::class, 'store'])->name('contacts.store');
    Route::patch('/contacts/{contact}', [ContactsController::class, 'update'])->name('contacts.update');
    Route::delete('/contacts/{contact}', [ContactsController::class, 'destroy'])->name('contacts.destroy');
    Route::get('/templates', [TemplatesController::class, 'index'])->name('templates.index');
    Route::post('/templates', [TemplatesController::class, 'store'])->name('templates.store');
    Route::put('/templates/{template}', [TemplatesController::class, 'update'])->name('templates.update');
    Route::delete('/templates/{template}', [TemplatesController::class, 'destroy'])->name('templates.destroy');
    
    Route::middleware(['role:super_admin,admin'])->group(function () {
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('/settings/accounts', [WhatsappAccountController::class, 'store'])->name('accounts.store');
        Route::delete('/settings/accounts/{account}', [WhatsappAccountController::class, 'destroy'])->name('accounts.destroy');
        Route::get('/settings/team', [UsersController::class, 'index'])->name('users.index');
        Route::post('/settings/team', [UsersController::class, 'store'])->name('users.store');
        Route::delete('/settings/team/{user}', [UsersController::class, 'destroy'])->name('users.destroy');
    });

    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('/notifications/mark-all-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAllRead');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
