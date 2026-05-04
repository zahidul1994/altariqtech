<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Rap2hpoutre\LaravelLogViewer\LogViewerController;
use UniSharp\LaravelFilemanager\Lfm;

include __DIR__.'/sitemap.php';

Route::get('/lang/{locale}', function (string $locale) {
    if (! in_array($locale, ['en', 'ar'])) {
        abort(400);
    }
    Session::put('locale', $locale);
    return redirect()->back();
})->name('lang.switch');

Route::get('/', [HomeController::class, 'index']);
Route::get('/offline', [HomeController::class, 'index']);
Route::get('home', [HomeController::class, 'index'])->name('home');
Route::get('/login/{social}', [LoginController::class, 'socialLogin'])->where('social', 'x|facebook|linkedin|google|developer_link|bitbucket');
Route::get('/login/{social}/callback', [LoginController::class, 'handleProviderCallback'])->where('social', 'x|facebook|linkedin|google|developer_link|bitbucket');

Route::get('subscribe-submit', [SubscriberController::class, 'index']);
Route::post('/subscribe-submit', [SubscriberController::class, 'store'])->name('subscribeSubmit');
Auth::routes();
Route::group(['prefix' => 'filemanager', 'middleware' => ['auth']], function () {
    Lfm::routes();
});

Route::get('blogs', [BlogController::class, 'index']);
Route::get('blog/{slug}', [BlogController::class, 'show']);

Route::get('logs', [LogViewerController::class, 'index']);



Route::get('page/{slug}', [PageController::class, 'show']);
Route::post('contact-store', [PageController::class, 'store'])->name('contactStore');

Route::get('/authors', [UserController::class, 'index']);
Route::get('/author/{username}', [UserController::class, 'author'])->name('author');

Route::get('categories', [CategoryController::class, 'index']);
Route::get('category/{slug}', [CategoryController::class, 'show']);

Route::get('service', [ServiceController::class, 'index']);
Route::get('service/{slug}', [ServiceController::class, 'show']);
Route::post('order', [OrderController::class, 'store'])->name('orderStore');

Route::get('search', [SearchController::class, 'index']);

Route::get('gallery', [GalleryController::class, 'index']);
Route::get('gallery/{slug}', [GalleryController::class, 'show']);

