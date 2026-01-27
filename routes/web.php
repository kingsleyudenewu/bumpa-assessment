<?php

use App\Http\Controllers\AchievementPageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('achievements', [AchievementPageController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('achievements');

require __DIR__.'/settings.php';
