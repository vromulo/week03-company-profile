<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;

// Company Pages Routes
Route::get('/', [CompanyController::class, 'home'])->name('home');
Route::get('/about', [CompanyController::class, 'about'])->name('about');
Route::get('/services', [CompanyController::class, 'services'])->name('services');
Route::get('/menu', [CompanyController::class, 'menu'])->name('menu');
Route::get('/contact', [CompanyController::class, 'contact'])->name('contact');

// Contact Form Submission Route
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');