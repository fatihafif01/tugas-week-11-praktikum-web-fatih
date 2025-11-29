<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioControlle;

Route::get('/', [PortfolioControlle::class, 'home'])->name('home');
Route::get('/about', [PortfolioControlle::class, 'about'])->name('about');
Route::get('/contact', [PortfolioControlle::class, 'contact'])->name('contact');
Route::post('/contact', [PortfolioControlle::class, 'submitContact'])->name('contact.submit');