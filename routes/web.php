<?php


use Illuminate\Support\Facades\Route;
Route::view('/', 'public.home')->name('home');
Route::view('/marketplace', 'public.marketplace')->name('marketplace');
Route::view('/about', 'public.about')->name('about');
Route::view('/contact', 'public.contact')->name('contact');
