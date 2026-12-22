<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects.index');
Route::get('/projects/{slug}', [PortfolioController::class, 'project'])->name('projects.show');
Route::get('/services', [PortfolioController::class, 'services'])->name('services');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::post('/contact', [PortfolioController::class, 'send'])->middleware('throttle:inquiries')->name('contact.send');
Route::get('/blog', [PortfolioController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PortfolioController::class, 'post'])->name('blog.show');
Route::get('/resume', [PortfolioController::class, 'resume'])->name('resume');
Route::get('/media/screenshots/{screenshot}', [PortfolioController::class, 'screenshot'])->name('media.screenshot');
Route::get('/robots.txt', [DiscoveryController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [DiscoveryController::class, 'sitemap'])->name('sitemap');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'auth.session', 'can:manage-portfolio'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/content/{resource}', [AdminController::class, 'index'])->name('content.index');
    Route::get('/content/{resource}/create', [AdminController::class, 'create'])->name('content.create');
    Route::get('/content/{resource}/{record}/edit', [AdminController::class, 'edit'])->whereNumber('record')->name('content.edit');
    Route::get('/content/{resource}/{record}/file', [AdminController::class, 'file'])->whereNumber('record')->name('content.file');
    Route::post('/content/{resource}', [AdminController::class, 'save'])->name('content.store');
    Route::put('/content/{resource}/{record}', [AdminController::class, 'save'])->whereNumber('record')->name('content.update');
    Route::delete('/content/{resource}/{record}', [AdminController::class, 'destroy'])->whereNumber('record')->name('content.destroy');
});
