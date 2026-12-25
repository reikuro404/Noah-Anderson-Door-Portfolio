<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::redirect('/home', '/', 301);
Route::redirect('/work', '/#works', 302);
Route::redirect('/my-story', '/about', 302);

Route::get('/seo-expert', fn (PortfolioController $c) => $c->service('seo-expert'))->name('services.seo');
Route::get('/meta-ads', fn (PortfolioController $c) => $c->service('meta-ads'))->name('services.meta');
Route::get('/google-ads', fn (PortfolioController $c) => $c->service('google-ads'))->name('services.google');
Route::get('/shopify-store-management', fn (PortfolioController $c) => $c->service('shopify-store-management'))->name('services.shopify');

Route::get('/results', [PortfolioController::class, 'results'])->name('results');
Route::get('/pricing', [PortfolioController::class, 'pricing'])->name('pricing');
Route::get('/process', [PortfolioController::class, 'process'])->name('process');
Route::get('/playbooks', [PortfolioController::class, 'playbooks'])->name('playbooks');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::get('/audit', [PortfolioController::class, 'audit'])->name('audit');
Route::get('/legal', [PortfolioController::class, 'legal'])->name('legal');
Route::get('/admin/enquiries', [PortfolioController::class, 'enquiries'])->name('admin.enquiries');

Route::post('/enquiries', [PortfolioController::class, 'submitEnquiry'])->middleware('throttle:10,1')->name('enquiries.store');
