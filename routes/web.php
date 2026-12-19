<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecapController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('transactions.index');
    }

    return view('welcome');
})->name('landing');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('transactions.index');
    })->name('dashboard');

    Route::resource('transactions', TransactionController::class)->except(['show']);

    Route::get('/ai-whatsapp', [TransactionController::class, 'upcomingWhatsapp'])
        ->name('upcoming.whatsapp');
    Route::get('/rekap', [RecapController::class, 'index'])->name('recap.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/whatsapp', [ProfileController::class, 'updateWhatsapp'])
        ->name('profile.whatsapp.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
