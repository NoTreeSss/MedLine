<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/services', 'pages::services')->name('services');
Route::livewire('/doctors', 'pages::doctors')->name('doctors');
Route::livewire('/reviews', 'pages::reviews')->name('reviews');
Route::livewire('/contacts', 'pages::contacts')->name('contacts');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/appointments', 'pages::admin.appointments')->name('appointments');
    Route::livewire('/services', 'pages::admin.services')->name('services');
    Route::livewire('/doctors', 'pages::admin.doctors')->name('doctors');
    Route::livewire('/reviews', 'pages::admin.reviews')->name('reviews');
});

require __DIR__.'/settings.php';
