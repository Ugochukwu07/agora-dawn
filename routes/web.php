<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FailedJobController as AdminFailedJobController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\LegalDocumentController as AdminLegalDocumentController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\NewsletterCampaignController as AdminNewsletterCampaignController;
use App\Http\Controllers\Admin\NewsletterSubscriberController as AdminNewsletterSubscriberController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DigitalLibraryController;
use App\Http\Controllers\LegalDocumentController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDigitalAssetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SitemapController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'categories' => Cache::remember(
            'homepage.categories',
            now()->addHour(),
            fn () => Category::active()->latest()->take(10)->get(),
        ),
        'featuredProducts' => Cache::remember(
            'homepage.featured_products',
            now()->addHour(),
            fn () => Product::active()
                ->where('is_featured', true)
                ->with(['category', 'images'])
                ->latest()
                ->take(8)
                ->get(),
        ),
    ]);
});

Route::get('/account', [AccountController::class, 'show'])
    ->middleware('auth')
    ->name('account');

Route::get('/products', function () {
    return view('products.index');
})->name('products.index');

Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/cart', function () {
    return view('cart.show');
})->name('cart.show');

Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/checkout/callback/{order:order_number}', [CheckoutController::class, 'callback'])->name('checkout.callback');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/orders/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');

Route::middleware('signed')->group(function () {
    Route::get('/orders/{order:order_number}/files/{digitalAsset}', [OrderDigitalAssetController::class, 'show'])->name('orders.digital-assets.show');
    Route::get('/orders/{order:order_number}/files/{digitalAsset}/stream', [OrderDigitalAssetController::class, 'stream'])->name('orders.digital-assets.stream');
});

Route::get('/privacy-policy', [LegalDocumentController::class, 'privacy'])->name('legal.privacy');
Route::get('/terms-conditions', [LegalDocumentController::class, 'terms'])->name('legal.terms');
Route::get('/about', [LegalDocumentController::class, 'about'])->name('pages.about');

Route::post('/newsletter/subscribe', [NewsletterSubscriptionController::class, 'store'])->name('newsletter.subscribe');

Route::prefix('account')->name('account.')->middleware('auth')->group(function () {
    Route::resource('addresses', AddressController::class)->except('show');
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('digital-library', [DigitalLibraryController::class, 'index'])->name('digital-library');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AdminLoginController::class, 'create'])->name('login');
        Route::post('login', [AdminLoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', AdminCategoryController::class)->except('show');

        Route::get('products/generate-sku', [AdminProductController::class, 'generateSku'])->name('products.generate-sku');
        Route::resource('products', AdminProductController::class)->except('show');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order:order_number}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::put('orders/{order:order_number}', [AdminOrderController::class, 'update'])->name('orders.update');

        Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/{user}', [AdminCustomerController::class, 'show'])->name('customers.show');
        Route::put('customers/{user}/toggle-admin', [AdminCustomerController::class, 'toggleAdmin'])->name('customers.toggle-admin');

        Route::get('inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
        Route::put('inventory/{product}', [AdminInventoryController::class, 'update'])->name('inventory.update');

        Route::get('settings', [AdminSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [AdminSettingsController::class, 'update'])->name('settings.update');

        Route::get('documents', [AdminLegalDocumentController::class, 'index'])->name('documents.index');
        Route::get('documents/{legalDocument}/edit', [AdminLegalDocumentController::class, 'edit'])->name('documents.edit');
        Route::put('documents/{legalDocument}', [AdminLegalDocumentController::class, 'update'])->name('documents.update');

        Route::get('newsletter-subscribers', [AdminNewsletterSubscriberController::class, 'index'])->name('newsletter-subscribers.index');
        Route::delete('newsletter-subscribers/{newsletterSubscriber}', [AdminNewsletterSubscriberController::class, 'destroy'])->name('newsletter-subscribers.destroy');

        Route::get('newsletter-campaigns', [AdminNewsletterCampaignController::class, 'index'])->name('newsletter-campaigns.index');
        Route::get('newsletter-campaigns/create', [AdminNewsletterCampaignController::class, 'create'])->name('newsletter-campaigns.create');
        Route::get('newsletter-campaigns/{newsletterCampaign}', [AdminNewsletterCampaignController::class, 'show'])->name('newsletter-campaigns.show');
        Route::post('newsletter-campaigns', [AdminNewsletterCampaignController::class, 'store'])->name('newsletter-campaigns.store');

        Route::get('failed-jobs', [AdminFailedJobController::class, 'index'])->name('failed-jobs.index');
        Route::post('failed-jobs/{failedJob}/retry', [AdminFailedJobController::class, 'retry'])->name('failed-jobs.retry');
        Route::delete('failed-jobs/{failedJob}', [AdminFailedJobController::class, 'destroy'])->name('failed-jobs.destroy');
    });
});
