<?php

// routes/web.php

use App\Http\Controllers\FlowerController;
use App\Http\Controllers\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FlowerController::class, 'index'])->name('flowers.index');
Route::get('/flowers/{id}', [FlowerController::class, 'show'])->name('flowers.show');
Route::post('/flowers/send', [FlowerController::class, 'sendFlowerDetails'])->name('flowers.send');

Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::post('/announcements/send', [AnnouncementController::class, 'send'])->name('announcements.send');