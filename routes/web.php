<?php

use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\GirisController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\FrontendBlogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LanguageController;

Route::get('/', [FrontendBlogController::class, 'frontendWelcome'])->name('frontendwelcome');

Route::prefix('register')->controller(GirisController::class)->group(function () {
    Route::get('/', 'registerView')->name('registerView');
    Route::post('/', 'register')->name('register');
});

Route::prefix('login')->controller(GirisController::class)->group(function () {
    Route::get('/', 'loginView')->name('loginView');
    Route::post('/', 'login')->name('login');
});

Route::prefix('cikis')->controller(GirisController::class)->group(function () {
    Route::post('/logout', 'logout')->name('logout');
});


Route::prefix('admin')->middleware('auth')->controller(BlogController::class)->group(function () {
    Route::get('/', 'adminView')->name('adminView');
    Route::get('/profile', 'profileView')->name('profileView');
    Route::get('/submit', 'submitView')->name('submitView');


    Route::get('/blogekle', 'blogekleView')->name('blogekleView');
    Route::post('/blogekle', 'store')->name('blogekle');
    Route::get('/blogliste', 'bloglisteView')->name('bloglisteView');
    Route::post('/blogliste', 'blogStore')->name('blogStore');

    Route::delete('/blogs/{blog}', 'destroy')->name('blog.destroy');
    Route::put('blogedit/{id}', 'blogeditleme')->name('blogedit');
});


Route::prefix('admin')->middleware('auth')->controller(ExperienceController::class)->group(function () {
    Route::get('/experience', 'experienceView')->name('experienceView');
    Route::post('/experience', 'experienceadd')->name('experience');
    Route::get('/experiencelist', 'experiencelisteView')->name('experiencelisteView');
    Route::put('/experience/{id}', 'experienceUpdate')->name('experience.update');
    Route::delete('/experience/{id}', 'experienceDestroy')->name('experience.destroy');

});


//frontendblog sayfalarını görüntüleme
Route::prefix('blogs')->group(function () {
    Route::get('/', [BlogController::class, 'blogsayfasiView'])->name('blogsayfasiView');
    Route::get('/{id}', [FrontendBlogController::class, 'frontendBlogDetail'])->name('frontend.blog.detail');
});

// Frontend (anasayfa verilerini çekmek)
Route::get('/', [FrontendBlogController::class, 'frontendWelcome'])->name('frontendwelcome');



// Dil değiştirme rotası
Route::get('language/{locale}', [LanguageController::class, 'change'])->name('lang.change');
