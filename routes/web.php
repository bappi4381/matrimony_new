<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\VedioBlogController as AdminVedioBlogController;
use App\Http\Controllers\Admin\BiodataController as AdminBiodataController;
use App\Http\Controllers\Admin\AboutUsController as AdminAboutUsController;
use App\Http\Controllers\Admin\SuccessStoryController as AdminSuccessStoriesController;
use App\Http\Controllers\Admin\MessagesController as AdminMessagesController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;

use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\LoginController as UserLoginController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

// User Authentication Routes
Route::middleware(['guest:web'])->group(function () {
    Route::get('/login', [UserLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserLoginController::class, 'login']);
});

// User Dashboard Routes
Route::middleware(['user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [UserLoginController::class, 'logout'])->name('logout');
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->middleware(['guest:admin'])->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login']);
});

// Admin Dashboard Routes
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('sliders', AdminSliderController::class);
    Route::resource('blogs', AdminBlogController::class);
    Route::resource('videoblogs', AdminVedioBlogController::class);
    Route::resource('biodatas', AdminBiodataController::class);
    Route::get('about-us', [AdminAboutUsController::class, 'index'])->name('about-us.index');
    Route::get('about-us/form', [AdminAboutUsController::class, 'createOrEdit'])->name('about-us.form');
    Route::post('about-us/save', [AdminAboutUsController::class, 'storeOrUpdate'])->name('about-us.save');
    Route::resource('success-stories', AdminSuccessStoriesController::class);
    Route::get('/messages', [AdminMessagesController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [AdminMessagesController::class, 'show'])->name('messages.show');

    Route::resource('users', AdminUserController::class)->only(['index','show']);
    Route::get('active/users', [AdminUserController::class, 'active'])->name('users.active'); 

    Route::get('users/{user}/biodata', [AdminUserController::class, 'createBiodata'])->name('admin.users.biodata.create');
    Route::post('users/{user}/biodata', [AdminUserController::class,'storeBiodata'])->name('users.biodata');

    Route::resource('packages', AdminPackageController::class);

    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});
