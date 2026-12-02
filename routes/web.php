<?php

use App\Http\Controllers\Frontend\DocumentController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PostController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\QuoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ZaloWebhookController;
use Illuminate\Support\Facades\Route;

// Zalo Bot gọi vào đây (xác thực bằng header X-Bot-Api-Secret-Token)
Route::post('/zalo/webhook', ZaloWebhookController::class)->name('zalo.webhook');

// ---------- Website Mixiang ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [\App\Http\Controllers\Frontend\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [\App\Http\Controllers\Frontend\SeoController::class, 'robots'])->name('robots');
Route::get('/lang/{locale}', [HomeController::class, 'lang'])->name('lang');
Route::get('/ve-mixiang', [PageController::class, 'about'])->name('about');
Route::get('/lien-he', [PageController::class, 'contact'])->name('contact');

Route::get('/san-pham', [ProductController::class, 'index'])->name('products');
Route::get('/san-pham/{slug}', [ProductController::class, 'show'])->name('product');
Route::get('/tu-van', [ProductController::class, 'advisor'])->name('advisor');
Route::get('/dai-ly', fn () => redirect(route('home').'#dai-ly'))->name('agent');

Route::get('/tai-lieu', [DocumentController::class, 'index'])->name('documents');
Route::get('/tin-tuc', [PostController::class, 'index'])->name('blog');
Route::get('/tin-tuc/{slug}', [PostController::class, 'show'])->name('post');

// Danh sách báo giá nằm ở trình duyệt; form gửi JSON tới /api/lead
Route::get('/bao-gia', [QuoteController::class, 'show'])->name('quote');
Route::post('/api/lead', [QuoteController::class, 'lead'])->name('lead')->middleware('throttle:20,1');

// Dashboard redirect
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Trang tĩnh trong CMS (đặt cuối)
Route::get('/{slug}', [PageController::class, 'show'])->name('pages.show')->where('slug', '^(?!admin|api|login|register|logout|password|profile|storage|filemanager|zalo).*$');

require __DIR__.'/auth.php';
