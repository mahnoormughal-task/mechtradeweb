<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\MarketplaceController;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::view('/dashboard', 'dashboard')->name('dashboard')->middleware('auth');
Route::view('/forum', 'forum')->name('forum');
Route::view('/forum/create', 'forum-create')->name('forum.create')->middleware('auth');
Route::view('/forum/post', 'forum-post')->name('forum.post')->middleware('auth');
Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace');
Route::get('/marketplace/create', [MarketplaceController::class, 'create'])->name('marketplace.create')->middleware('auth');
Route::post('/marketplace', [MarketplaceController::class, 'store'])->name('marketplace.store')->middleware('auth');
Route::get('/marketplace/{id}', [MarketplaceController::class, 'show'])->name('marketplace.show');
Route::get('/contracts', [ContractController::class, 'index'])->name('contracts');
Route::get('/contracts/create', [ContractController::class, 'create'])->name('contracts.create')->middleware('auth');
Route::post('/contracts', [ContractController::class, 'store'])->name('contracts.store')->middleware('auth');
Route::get('/contracts/{id}/edit', [ContractController::class, 'edit'])->name('contracts.edit')->middleware('auth');
Route::put('/contracts/{id}', [ContractController::class, 'update'])->name('contracts.update')->middleware('auth');
Route::get('/contracts/{id}', [ContractController::class, 'show'])->name('contracts.show');
Route::get('/profile', [ProfileController::class, 'index'])->name('profile')->middleware('auth');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit')->middleware('auth');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

Auth::routes();

Route::view('/register', 'registration')->name('register');
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
