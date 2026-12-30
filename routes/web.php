<?php
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
// Rate limiting is handled inside the controller, with friendly messages instead of a raw 429 page.
Route::post('/contact', [PortfolioController::class, 'contact'])->name('contact');
