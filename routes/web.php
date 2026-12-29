<?php

use App\Http\Controllers\ApplicationDocumentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\WhistleblowingController;
use App\Http\Middleware\PreviewResponse;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
Route::get('/robots.txt', [SeoController::class, 'robots']);

Route::redirect('/login', '/admin/login')->name('login');
Route::middleware(['auth', PreviewResponse::class])->prefix('/admin/pratinjau')->group(function () {
    Route::get('/berita/{post}', [PostController::class, 'preview'])->middleware('can:update,post')->name('posts.preview');
    Route::get('/halaman/{page}', [PageController::class, 'preview'])->middleware('can:update,page')->name('pages.preview');
    Route::get('/blok/{block}', [PageController::class, 'blockPreview'])->middleware('can:update,block')->name('blocks.preview');
});

Route::get('/admin/lamaran/{application}/dokumen/{index}', ApplicationDocumentController::class)->middleware(['auth', 'can:manage-system'])->name('applications.document');

Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::post('/karir/lamaran', [JobApplicationController::class, 'store'])->middleware('throttle:5,1')->name('jobs.apply');
Route::post('/whistleblowing', [WhistleblowingController::class, 'store'])->middleware('throttle:5,1')->name('whistleblowing.store');

Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/{file}.html', LegacyRedirectController::class)->where('file', '[A-Za-z0-9/_-]+');
Route::get('/{path?}', [PageController::class, 'show'])->where('path', '^(?!admin|livewire|filament|storage|assets|up).*$')->name('page');
