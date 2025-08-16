<?php

use App\Http\Controllers\ComposeNotificationController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicUserController;
use App\Http\Controllers\UserSettingsController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// admin routes
Route::prefix('admin')->middleware(['auth:admin', 'can:admin'])->group(function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('admin.dash');
    Route::get('/users', [PublicUserController::class, 'index'])->name('users.list');
    Route::get('/impersonate/{user}', [ImpersonationController::class, 'start'])->name('impersonate.start');

    Route::get('/notifications/new', [ComposeNotificationController::class, 'create'])->name('admin.notification.new');
    Route::post('/notifications', [ComposeNotificationController::class, 'store']);

    Route::get('/notifications', [ComposeNotificationController::class, 'page'])
        ->name('admin.notifications.page');
    Route::get('/notifications/list', [ComposeNotificationController::class, 'list'])
        ->name('admin.notifications.list');

    Route::get('/users/search', [ComposeNotificationController::class, 'search']);
});




Auth::routes();
Route::redirect('/', '/admin');    
Route::middleware('auth:web')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);

    Route::get('/settings', [UserSettingsController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [UserSettingsController::class, 'update'])->name('settings.update');
    Route::get('/user', fn() => auth()->user());
});
