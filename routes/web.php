<?php

use Illuminate\Support\Facades\Route;

// Import Livewire components
use App\Livewire\Post\Table as PostTable;
use App\Livewire\Users\Table as UsersTable;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Appearance;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


Route::get('/', fn () => view('welcome'))->name('home');

Route::get('/users', UsersTable::class)->name('users.index');
Route::get('/posts', PostTable::class)->name('posts.index');

Route::get('/settings/profile', Profile::class)->name('settings.profile');
Route::get('/settings/password', Password::class)->name('settings.password');
Route::get('/settings/appearance', Appearance::class)->name('settings.appearance');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');
