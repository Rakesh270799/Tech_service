<?php

use App\Http\Controllers\queryController;
use App\Http\Controllers\routeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [routeController::class, 'index'])->name('home');
Route::get('/about', [routeController::class, 'about'])->name('about');
Route::get('/service', [routeController::class, 'service'])->name('service');
Route::get('/pricingPlans', [routeController::class, 'pricingPlans'])->name('pricingPlans');
Route::get('/career', [routeController::class, 'career'])->name('career');
Route::get('/contact', [routeController::class, 'contact'])->name('contact');
Route::get('/quote', [routeController::class, 'quote'])->name('quote');
Route::post('/quoteEnquiry', [queryController::class, 'index'])->name('quoteEnquiry');

