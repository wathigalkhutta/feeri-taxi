<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('dashboard'))->name('dashboard');

Route::get('/welcome', fn () => view('welcome'))->name('welcome');
Route::get('/users', fn () => view('users'))->name('users.index');
Route::get('/drivers', fn () => view('drivers'))->name('drivers.index');
Route::get('/settings', fn () => view('admin_settings'))->name('settings.index');
Route::get('/complaints', fn () => view('complaints'))->name('complaints.index');
Route::get('/notifications', fn () => view('notifications'))->name('notifications.index');
Route::get('/payments', fn () => view('payments'))->name('payments.index');
Route::get('/pricing', fn () => view('pricing'))->name('pricing.index');
Route::get('/reports', fn () => view('reports'))->name('reports.index');
Route::get('/rides', fn () => view('rides'))->name('rides.index');
Route::get('/support', fn () => view('support'))->name('support.index');
Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['ar', 'en'])) {
        abort(400);
    }
    session(['locale' => $locale]);
    return back();
})->name('lang.switch');