<?php

use App\Http\Controllers\PublicOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicOrderController::class, 'index'])->name('beranda');
Route::post('/po', [PublicOrderController::class, 'store'])->name('po.store');
Route::get('/po/{order:kode_po}', [PublicOrderController::class, 'show'])->name('po.show');
