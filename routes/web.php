<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::view('/login', 'pages.login')->name('login');
    Route::view('/register', 'pages.register')->name('register');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'pages.dashboard')->name('dashboard');
    Route::view('/members', 'pages.members')->name('members');
    Route::view('/workouts', 'pages.workouts')->name('workouts');
    Route::view('/attendance', 'pages.attendance')->name('attendance');
    Route::view('/journal', 'pages.journal')->name('journal');
    Route::view('/chat', 'pages.chat')->name('chat');
    Route::view('/profile', 'pages.profile')->name('profile');
    Route::view('/notifications', 'pages.notifications')->name('notifications');
    Route::view('/pos', 'pages.pos')->name('pos');
    Route::view('/reports', 'pages.reports')->name('reports');
    Route::view('/recycle-bin', 'pages.recycle-bin')->name('recycle-bin');

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/dashboard')->name('dashboard');
        Route::view('/settings', 'pages.admin.settings')->name('settings');
        Route::view('/users', 'pages.members')->name('users');
    });
});
