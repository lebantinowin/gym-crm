<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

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

    Route::post('/members/{member}/update', function (App\Models\User $member) {
        abort_unless($member->role === 'user', 404);

        $data = request()->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,'.$member->id,
            'password' => 'nullable|string|min:8',
            'fitness_goal' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:1|max:999',
            'height' => 'nullable|numeric|min:1|max:999',
            'gender' => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'membership_status' => 'required|in:member,non_member',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        $member->name = $data['name'];
        $member->email = $data['email'];
        $member->fitness_goal = $data['fitness_goal'] ?: null;
        $member->weight = $data['weight'] ?: null;
        $member->height = $data['height'] ?: null;
        $member->gender = $data['gender'] ?: null;
        $member->birth_date = $data['birth_date'] ?: null;
        $member->membership_status = $data['membership_status'];

        if (! empty($data['password'])) {
            $member->password = Illuminate\Support\Facades\Hash::make($data['password']);
        }

        if (request()->hasFile('profile_picture')) {
            if ($member->profile_picture && $member->profile_picture !== 'default.png') {
                Storage::disk('public')->delete($member->profile_picture);
            }
            $member->profile_picture = request()->file('profile_picture')->store('profile_pictures', 'public');
        }

        $member->save();

        return redirect()->route('members')->with('success', 'Member updated successfully.');
    })->name('members.update');
});
