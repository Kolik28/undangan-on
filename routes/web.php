<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InvitationController;
use App\Http\Controllers\Admin\InvitationGuestController;
use App\Http\Controllers\Admin\InvitationPhotoController;
use App\Http\Controllers\Admin\InvitationWishController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\InvitationPublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('invitations', InvitationController::class)->except(['show']);

    Route::get('invitations/{invitation}/photos', [InvitationPhotoController::class, 'index'])
        ->name('invitations.photos.index');
    Route::post('invitations/{invitation}/photos', [InvitationPhotoController::class, 'store'])
        ->name('invitations.photos.store');
    Route::delete('invitations/{invitation}/photos/{photo}', [InvitationPhotoController::class, 'destroy'])
        ->name('invitations.photos.destroy');

    Route::get('invitations/{invitation}/guests', [InvitationGuestController::class, 'index'])
        ->name('invitations.guests.index');
    Route::post('invitations/{invitation}/guests', [InvitationGuestController::class, 'store'])
        ->name('invitations.guests.store');
    Route::delete('invitations/{invitation}/guests/{guest}', [InvitationGuestController::class, 'destroy'])
        ->name('invitations.guests.destroy');

    Route::get('invitations/{invitation}/wishes', [InvitationWishController::class, 'index'])
        ->name('invitations.wishes.index');
    Route::patch('invitations/{invitation}/wishes/{wish}/toggle', [InvitationWishController::class, 'toggle'])
        ->name('invitations.wishes.toggle');
    Route::delete('invitations/{invitation}/wishes/{wish}', [InvitationWishController::class, 'destroy'])
        ->name('invitations.wishes.destroy');
});

Route::get('/{slug}', [InvitationPublicController::class, 'show'])->name('undangan.show');
Route::post('/{slug}/wishes', [InvitationPublicController::class, 'storeWish'])->name('undangan.wishes.store');
