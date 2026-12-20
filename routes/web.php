<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

/*
| The public site only: the landing page and a page for each of our projects. No database, no sign-in,
| no forms; visitors reach us on WhatsApp. The rest of the code (admin, portal, suite) stays in the
| repository but is not mounted.
*/
Route::get('/', LandingController::class)->name('home');
Route::get('/work/{slug}', [WorkController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('work.show');
