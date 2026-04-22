<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitemapController;

Route::get('sitemap.xml',  [SitemapController::class,'index']);
Route::get('blog.xml',  [SitemapController::class,'blog']);
Route::get('news.xml',  [SitemapController::class,'news']);
Route::get('disease.xml',  [SitemapController::class,'disease']);
Route::get('medicine.xml',  [SitemapController::class,'medicine']);
Route::get('event.xml',  [SitemapController::class,'event']);
Route::get('vote.xml',  [SitemapController::class,'vote']);
Route::get('service.xml',  [SitemapController::class,'service']);
Route::get('tool.xml',  [SitemapController::class,'tool']);
Route::get('organization.xml',  [SitemapController::class,'organization']);
Route::get('rssfeeds',  [SitemapController::class,'feed']);
Route::get('static.xml',  [SitemapController::class,'staticPage']);

