<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\PublicInvitationController;
use App\Http\Controllers\PublicWishController;
use Illuminate\Support\Facades\Route;


Route::get('/',[LandingController::class,'index']);

Route::get('/preview/{produk}', [\App\Http\Controllers\PreviewController::class, 'show'])->name('preview.show');

Route::post('/{slug}/ucapan', [PublicWishController::class, 'store'])
    ->name('wishes.store')
    ->middleware('throttle:10,1');
Route::get('/{slug}', [PublicInvitationController::class, 'show'])
    ->where('slug', '[a-zA-Z0-9-]+')
    ->name('invitation.public');
