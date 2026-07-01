<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('index');
})-> name('home');

Route::get('book-online', function () {
    return view('book');
})-> name('book');

Route::get('about-us', function () {
    return view('about');
})-> name('about');

Route::get('our-services', function () {
    return view('services');
})-> name('services');

Route::get('our-fleets', function () {
    return view('fleets');
})-> name('fleets');

Route::get('contact-us', [ContactController::class, 'Index'])->name('contact');
Route::post('contact-us', [ContactController::class, 'ContactEmail'])->name('contact.submit');

Route::get('our-services/corporate-transportation', function () {
    return view('services.corporate-transportation');
})-> name('corporate-transportation');

Route::get('our-services/hourly-limo', function () {
    return view('services.hourly-limo');
})-> name('hourly-limo');

Route::get('our-services/airport-transfers', function () {
    return view('services.airport-transfers');
})-> name('airport-transfers');

Route::get('our-services/group-transportation', function () {
    return view('services.group-transportation');
})-> name('group-transportation');

Route::get('our-services/wedding-limo', function () {
    return view('services.wedding-limo');
})-> name('wedding-limo');

Route::get('our-services/wine-tours', function () {
    return view('services.wine-tours');
})-> name('wine-tours');

Route::get('our-services/city-tour', function () {
    return view('services.city-tour');
})-> name('city-tour');

Route::get('our-services/prom-limo', function () {
    return view('services.prom-limo');
})-> name('prom-limo');

Route::get('our-services/night-out', function () {
    return view('services.night-out');
})-> name('night-out');
