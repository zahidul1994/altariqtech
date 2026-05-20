<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitemapController;

Route::get('sitemap.xml',  [SitemapController::class,'index']);
Route::get('service.xml',  [SitemapController::class,'service']);
Route::get('static.xml',  [SitemapController::class,'staticPage']);

