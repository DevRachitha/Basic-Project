<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\HomeController;
use App\Http\Controllers\backend\ReviewController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\TeamController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.index');
});

Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Activities

Route::get('/admin/logout', [AdminController::class, 'adminLogout'])->name('admin.logout');
require __DIR__ . '/auth.php';
Route::post('/admin/login', [AdminController::class, 'adminLogin'])->name('admin.login');
Route::get('/verify', [AdminController::class, 'showVerification'])->name('custom.verification.form');
Route::post('/verify', [AdminController::class, 'verificationVerify'])->name('custom.verification.verify');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [AdminController::class, 'adminProfile'])->name('admin.profile');
    Route::post('/profile/store', [AdminController::class, 'saveProfileData'])->name('profile.store');
    Route::post('/admin/password/update', [AdminController::class, 'passwordUpdate'])->name('admin.password.update');
});

Route::middleware('auth')->group(function () {
    Route::controller(ReviewController::class)->group(function () {
        Route::get('/all/review', 'allReviews')->name('all.review');
        Route::get('/add/review', 'addReviews')->name('add.review');
        Route::post('/store/review', 'storeReviews')->name('store.review');
        Route::get('/edit/review/{id}', 'editReviews')->name('edit.review');
        Route::post('/update/review', 'updateReviews')->name('update.review');
        Route::get('/delete/review/{id}', 'deleteReviews')->name('delete.review');
    });
    Route::controller(SliderController::class)->group(function () {
        Route::get('/get/slider', 'allSliders')->name('get.slider');
        Route::post('/update/slider', 'updateSliders')->name('update.slider');
        Route::post('/edit-slider/{id}', 'editSliders');
        Route::post('/edit-features/{id}', 'editFeatures');
        Route::post('/edit-reviews/{id}', 'editReviews');
        Route::post('/edit-answers/{id}', 'editAnswers');
    });
    Route::controller(HomeController::class)->group(function () {
        Route::get('/get/features', 'allFeatures')->name('all.features');
        Route::get('/add/features', 'addFeatures')->name('add.features');
        Route::post('/store/features', [HomeController::class, 'storeFeatures'])->name('store.features');
        Route::get('/edit/features/{id}', 'editFeatures')->name('edit.features');
        Route::post('/update/features', 'updateFeatures')->name('update.features');
        Route::get('/delete/features/{id}', 'deleteFeatures')->name('delete.features');
    });

    Route::controller(HomeController::class)->group(function () {
        Route::get('/get/clarifies', 'allClarifies')->name('get.clarifies');
        Route::post('/update/clarifies', 'updateClarifies')->name('update.clarifies');
    });

    Route::controller(HomeController::class)->group(function () {
        Route::get('/get/usabilities', 'allUsabilities')->name('get.usability');
        Route::post('/update/usabilities', 'updateUsabilities')->name('update.usability');
    });

    Route::controller(HomeController::class)->group(function () {
        Route::get('/all/faqs', 'allFaqs')->name('get.faqs');
        Route::get('/add/faqs', 'addFaqs')->name('add.faqs');
        Route::post('/store/faqs', 'storeFaqs')->name('store.faqs');
        Route::get('/update/faqs/{id}', 'editFaqs')->name('edit.faqs');
        Route::post('/update/faqs', 'updateFaqs')->name('update.faqs');
        Route::get('/delete/faqs/{id}', 'deleteFaqs')->name('delete.faqs');
    });

    Route::controller(TeamController::class)->group(function () {
        Route::get('/all/team', 'allTeam')->name('our.team');
        Route::get('/add/team', 'addTeam')->name('add.team');
        Route::post('/store/team', 'storeTeam')->name('store.team');
        Route::get('/edit/team/{id}', 'editTeam')->name('edit.team');
        Route::post('/update/team', 'updateTeam')->name('update.team');
        Route::get('/delete/team/{id}', 'deleteTeam')->name('delete.team');
    });
});

Route::get('/team', [FrontendController::class, 'ourTeam'])->name('all.team');
