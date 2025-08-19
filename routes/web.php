<?php

use App\Models\User;
use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::middleware(['auth'])->group(function () {

    Route::get('/chats', function(){
        // $users = User::where('id', '!=', Auth::id())
        $users = User::where('id', '!=', Auth::id())
                    ->get();

        return view('dashboard', compact('users'));
    })->name('dashboard');
    
    // chats room
    Route::get('/chat/{user}', App\Livewire\Chat::class)->name('chat');

    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
