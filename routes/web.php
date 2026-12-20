<?php
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [PortfolioController::class, 'contact'])
    ->middleware('throttle:5,10')   // max 5 messages per 10 minutes per visitor
    ->name('contact');
