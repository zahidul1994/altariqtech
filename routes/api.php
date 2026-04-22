<?php

use App\Http\Controllers\Api\AuthorProfileController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\DiseaseController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\GiftCardController;
use App\Http\Controllers\Api\HolidayController;
use App\Http\Controllers\Api\MedicineController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\OrganizationController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\ToolController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/setting', [SettingController::class, 'setting']);
Route::get('/blogs', [BlogController::class, 'index']);
Route::get('/blog-comment/{slug}', [CommentController::class, 'blogComment']);
Route::post('/comment-store', [CommentController::class, 'store']);


Route::get('/latest-blogs', [BlogController::class, 'latest']);
Route::get('/latest-holiday', [HolidayController::class, 'latest']);

Route::get('/latest-disease', [DiseaseController::class, 'latest']);
Route::get('/medicines', [MedicineController::class, 'index']);
Route::get('/latest-medicine', [MedicineController::class, 'latest']);


Route::get('/diseases', [DiseaseController::class, 'index']);

Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{id}', [NewsController::class, 'show']);
Route::get('/news-related', [NewsController::class, 'related']);

Route::prefix('author')->group(function () {
    Route::get('/{username}', [AuthorProfileController::class, 'profile']);
    Route::get('/{username}/blogs', [AuthorProfileController::class, 'blogs']);
    Route::get('/{username}/news', [AuthorProfileController::class, 'news']);
    Route::get('/{username}/comments', [AuthorProfileController::class, 'comments']);
});

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/{slug}/blogs', [CategoryController::class, 'blogs']);
    Route::get('/{slug}/news', [CategoryController::class, 'news']);
   
});
Route::prefix('gift-card')->group(function () {
    Route::get('/', [GiftCardController::class, 'index']);
    Route::get('/{slug}', [GiftCardController::class, 'show']);
   
});

Route::get('/events', [EventController::class, 'index']);
Route::get('/latest-event/{slug}', [EventController::class, 'latestBySlug']);

Route::get('/organizations', [OrganizationController::class, 'index']);
Route::get('/latest-organization/{slug}', [OrganizationController::class, 'latestBySlug']);


Route::get('/services', [ServiceController::class, 'index']);
Route::get('/latest-service/{slug}', [ServiceController::class, 'latestBySlug']);

Route::get('/tools', [ToolController::class, 'index']);
Route::get('/search', [SearchController::class, 'index']);



