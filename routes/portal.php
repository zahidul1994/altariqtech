<?php

use App\Http\Controllers\Portal\BlogController;
use App\Http\Controllers\Portal\CategoryController;
use App\Http\Controllers\Portal\CelebrateController;
use App\Http\Controllers\Portal\CommandController;
use App\Http\Controllers\Portal\ContactController;
use App\Http\Controllers\Portal\DashboardController;
use App\Http\Controllers\Portal\DatabackupController;
use App\Http\Controllers\Portal\DistrictController;
use App\Http\Controllers\Portal\DivisionController;
use App\Http\Controllers\Portal\GalleryController;
use App\Http\Controllers\Portal\GiftCardController;
use App\Http\Controllers\Portal\HolidayCalendarController;
use App\Http\Controllers\Portal\HolidayController;
use App\Http\Controllers\Portal\LanguageController;
use App\Http\Controllers\Portal\NotificationController;
use App\Http\Controllers\Portal\OrderController;
use App\Http\Controllers\Portal\PageController;
use App\Http\Controllers\Portal\ProfileController;
use App\Http\Controllers\Portal\ReviewController;
use App\Http\Controllers\Portal\RoleController;
use App\Http\Controllers\Portal\ServiceController;
use App\Http\Controllers\Portal\SettingController;
use App\Http\Controllers\Portal\SliderController;
use App\Http\Controllers\Portal\ThanaController;
use App\Http\Controllers\Portal\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['as' => 'portal.', 'middleware' => ['auth']], function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('database', DatabackupController::class);

    // #profile
    Route::get('profiles', [ProfileController::class, 'index'])->name('profiles');
    Route::post('profile-update', [ProfileController::class, 'profilesUpdate'])->name('profilesUpdate');
    Route::post('password-update', [ProfileController::class, 'passwordUpdate'])->name('passwordUpdate');
    Route::get('delete-fcm/{id}', [ProfileController::class, 'deleteFcm'])->name('deleteFcmToken');

    Route::get('setting', [SettingController::class, 'index'])->name('setting');
    Route::post('setting', [SettingController::class, 'settingUpdate'])->name('settingUpdate');
    // # smtp settings
    Route::get('smtp-settings', [SettingController::class, 'smtpIndex'])->name('smtpIndex');
    Route::post('smtp-settings', [SettingController::class, 'envKeyUpdate'])->name('envKeyUpdate');
    Route::get('setting-data', [SettingController::class, 'settingData'])->name('settingData');

    // #artisan command  start
    Route::get('command', [CommandController::class, 'index'])->name('artisanCommand');
    Route::get('artisan/{command}/{param}', [CommandController::class, 'artisan']);

    // #contacts   start
    Route::resource('contact', ContactController::class);
    Route::post('deleteallemail', [ContactController::class, 'allEmailDestroy'])->name('allEmailDestroy');

    // #profile
    Route::get('profiles', [ProfileController::class, 'index'])->name('profiles');
    Route::post('profile-update', [ProfileController::class, 'profilesUpdate'])->name('profilesUpdate');
    Route::post('password-update', [ProfileController::class, 'passwordUpdate'])->name('passwordUpdate');

    // #artisan command  start
    Route::get('command', [CommandController::class, 'index'])->name('artisanCommand');
    Route::get('artisan/{command}/{param}', [CommandController::class, 'artisan']);

    Route::resource('role', RoleController::class);
    Route::resource('user', UserController::class);
    Route::post('user-status', [UserController::class, 'updateStatus'])->name('userStatus');
    Route::get('panel-login/{id}', [UserController::class, 'panelLogin']);
    Route::get('my-login/{id}', [UserController::class, 'myLogin']);

    // #notification

    Route::resource('notifications', NotificationController::class);

    Route::resource('page', PageController::class);
    Route::get('duplicate-page/{id}', [PageController::class, 'duplicate'])->name('duplicatePage');
    Route::get('update-page-type/{id}/{type}', [PageController::class, 'updatePageType'])->name('updatePageType');

   

    Route::resource('slider-management', SliderController::class);
    Route::get('duplicate-slider/{id}', [SliderController::class, 'duplicate'])->name('duplicateSlider');
    Route::post('slider-status', [SliderController::class, 'updateStatus'])->name('sliderStatus');


    Route::resource('blog', BlogController::class);
    Route::get('duplicate-blog/{id}', [BlogController::class, 'duplicate']);
    Route::get('all-blog', [BlogController::class, 'allBlog']);

    Route::resource('category', CategoryController::class);
    Route::get('duplicate-category/{id}', [CategoryController::class, 'duplicate']);
    Route::get('all-category', [CategoryController::class, 'allCategory']);

    Route::get('all-language', [LanguageController::class, 'allLanguage']);
    Route::get('get-division-by-country/{countryId}', [DivisionController::class, 'getDivisionByCountry']);
    Route::get('get-district-by-division/{divisionId}', [DistrictController::class, 'getDistrictByDivision']);
    Route::get('get-thana-by-district/{districtId}', [ThanaController::class, 'getThanaByDistrict']);

    Route::resource('service', ServiceController::class);
    Route::get('duplicate-service/{id}', [ServiceController::class, 'duplicate']);
    Route::get('all-service', [ServiceController::class, 'allService']);

    Route::resource('order', OrderController::class);
    Route::get('duplicate-order/{id}', [OrderController::class, 'duplicate']);
    Route::get('all-order', [OrderController::class, 'allOrder']);
    Route::get('all-customer', [OrderController::class, 'allCustomer']);
    Route::patch('order/{id}/status', [OrderController::class, 'updateStatus']);

    Route::resource('gallery', GalleryController::class);
    Route::get('duplicate-gallery/{id}', [GalleryController::class, 'duplicate'])->name('duplicateGallery');
    Route::post('delete-gallery-photo', [GalleryController::class, 'deleteGalleryPhoto'])->name('deleteGalleryPhoto');
    Route::get('all-gallery', [GalleryController::class, 'allGallery'])->name('allGallery');

    Route::resource('review', ReviewController::class);
    Route::get('review-by-order/{order_id}', [ReviewController::class, 'getReviewByOrder']);
    Route::patch('review/{id}/status', [ReviewController::class, 'updateStatus']);
});
