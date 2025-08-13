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
// public routes
Route::get('/users', [PublicUserController::class, 'index'])->name('users.list');
Route::get('/impersonate/{user}', [ImpersonationController::class, 'start'])->name('impersonate.start');

Route::get('/admin/notifications/new', [ComposeNotificationController::class, 'create']); 
Route::post('/admin/notifications', [ComposeNotificationController::class, 'store']);

Route::get('/admin/notifications', [ComposeNotificationController::class, 'page'])
    ->name('admin.notifications.page');   
Route::get('/admin/notifications/list', [ComposeNotificationController::class, 'list'])
    ->name('admin.notifications.list');     

Route::get('/users/search', [ComposeNotificationController::class, 'search']);

Route::get('/', function () {
    return view('welcome'); 
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);

    Route::get('/settings', [UserSettingsController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [UserSettingsController::class, 'update'])->name('settings.update');
    Route::get('/user', fn () => auth()->user());
});
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
