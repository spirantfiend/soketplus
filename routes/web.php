<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GuideController as AdminGuideController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\MaintenanceController as AdminMaintenanceController;
use App\Http\Controllers\Admin\MediaController as AdminMediaController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\QuoteRequestController as AdminQuoteRequestController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\ShippingController as AdminShippingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerAccountController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Customer & Public Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/', [HomeController::class, 'index'])->name('home');

// Catalog & Shopping
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/categories', [ShopController::class, 'categories'])->name('categories.index');
Route::get('/category/{slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/brand/{slug}', [ShopController::class, 'brand'])->name('shop.brand');
Route::get('/deals', [ShopController::class, 'deals'])->name('shop.deals');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('shop.show');
Route::post('/product/{slug}/review', [ReviewController::class, 'store'])->name('reviews.store');
Route::post('/product/{slug}/question', [App\Http\Controllers\ProductQuestionController::class, 'store'])->name('questions.store');

// Electrical Knowledge & Calculators
Route::get('/electrical-guide', [GuideController::class, 'index'])->name('guides.index');
Route::get('/electrical-guide/calculator', [GuideController::class, 'calculator'])->name('guides.calculator');
Route::get('/calculator', fn() => redirect()->route('guides.calculator'))->name('calculator.index');
Route::get('/electrical-guide/{slug}', [GuideController::class, 'show'])->name('guides.show');
Route::get('/search', [ShopController::class, 'index'])->name('search.index');
Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');
Route::permanentRedirect('/guides', '/electrical-guide');

// CMS Static Pages
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/about', fn() => redirect()->route('page.show', 'about-us'))->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contact-us', fn() => redirect()->route('contact'));
Route::get('/faq', fn() => redirect()->route('page.show', 'faq'))->name('faq');
Route::get('/categories', [ShopController::class, 'categories'])->name('categories.index');
Route::get('/brands', fn() => redirect()->route('shop.brand', 'soket-plus'))->name('brands.index');
Route::get('/new-arrivals', fn() => redirect()->route('shop.index', ['sort' => 'latest']))->name('shop.new-arrivals');

// Order Tracking
Route::get('/order-track', [OrderTrackingController::class, 'index'])->name('orders.track');
Route::post('/order-track', [OrderTrackingController::class, 'track'])->name('orders.track.post');

// Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::get('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

// Payment Gateway Callbacks
Route::match(['get', 'post'], '/payment/{gateway}/success', [\App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');
Route::match(['get', 'post'], '/payment/{gateway}/fail', [\App\Http\Controllers\PaymentController::class, 'fail'])->name('payment.fail');
Route::match(['get', 'post'], '/payment/{gateway}/cancel', [\App\Http\Controllers\PaymentController::class, 'cancel'])->name('payment.cancel');

// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/move', [WishlistController::class, 'moveToCart'])->name('wishlist.move');
Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');

// Compare
Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::post('/compare/remove', [CompareController::class, 'remove'])->name('compare.remove');
Route::post('/compare/clear', [CompareController::class, 'clear'])->name('compare.clear');

// Wholesale / Contractor Quotes
Route::post('/quote-request', [QuoteRequestController::class, 'store'])->name('quote.request');

/*
|--------------------------------------------------------------------------
| AJAX & Internal API Endpoints
|--------------------------------------------------------------------------
*/
Route::prefix('api')->group(function () {
    Route::get('/search/live', [SearchController::class, 'liveSearch'])->name('api.search.live');
    Route::get('/cart/summary', [CartController::class, 'summary'])->name('api.cart.summary');
    Route::post('/cart/add', [CartController::class, 'add'])->name('api.cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('api.cart.update');
    Route::get('/cart/drawer', [CartController::class, 'drawerData'])->name('api.cart.drawer');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('api.wishlist.toggle');
    Route::post('/compare/add', [CompareController::class, 'add'])->name('api.compare.add');
    Route::post('/compare/remove', [CompareController::class, 'remove'])->name('api.compare.remove');
    Route::get('/products/{id}/quick-view', [ShopController::class, 'quickView'])->name('api.products.quickview');
    Route::post('/newsletter/subscribe', function (\Illuminate\Http\Request $request) {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'email' => 'required|email|max:255',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Please provide a valid email address.'], 422);
        }
        \Illuminate\Support\Facades\DB::table('newsletter_subscribers')->updateOrInsert(
            ['email' => strtolower($request->email)],
            ['updated_at' => now(), 'created_at' => now()]
        );
        return response()->json(['success' => true, 'message' => 'Thank you for subscribing to Soket Plus updates!']);
    })->name('newsletter.subscribe');
});

/*
|--------------------------------------------------------------------------
| Customer Authentication & Account Portal
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.post');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.post');
    
    // Forgot Password
    Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'processForgotPassword'])->name('password.email');
    
    // OTP Stubs
    Route::post('/otp/send', [CustomerAuthController::class, 'sendOtp'])->name('otp.send');
    Route::post('/otp/verify', [CustomerAuthController::class, 'verifyOtp'])->name('otp.verify');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    Route::get('/account', [CustomerAccountController::class, 'dashboard'])->name('account.dashboard');
    Route::get('/account/orders', [CustomerAccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{id}', [CustomerAccountController::class, 'orderDetail'])->name('account.order.detail');
    Route::get('/account/order/{id}', fn($id) => redirect()->route('account.order.detail', $id));
    Route::get('/account/orders/{id}/invoice', [CustomerAccountController::class, 'downloadInvoice'])->name('account.order.invoice');
    Route::post('/account/orders/{id}/reorder', [CustomerAccountController::class, 'reorder'])->name('account.order.reorder');
    Route::post('/account/orders/{id}/cancel', [CustomerAccountController::class, 'cancelOrder'])->name('account.order.cancel');
    Route::get('/account/orders/{id}/return', [App\Http\Controllers\OrderReturnController::class, 'create'])->name('account.order.return.create');
    Route::post('/account/orders/{id}/return', [App\Http\Controllers\OrderReturnController::class, 'store'])->name('account.order.return');
    Route::post('/account/orders/{id}/refund', [CustomerAccountController::class, 'requestRefund'])->name('account.order.refund');
    
    Route::get('/account/addresses', [CustomerAccountController::class, 'addresses'])->name('account.addresses');
    Route::post('/account/addresses', [CustomerAccountController::class, 'storeAddress'])->name('account.addresses.store');
    Route::delete('/account/addresses/{id}', [CustomerAccountController::class, 'deleteAddress'])->name('account.addresses.delete');
    
    Route::get('/account/reviews', [CustomerAccountController::class, 'reviews'])->name('account.reviews');
    Route::get('/account/coupons', [CustomerAccountController::class, 'coupons'])->name('account.coupons');
    Route::get('/account/notifications', [CustomerAccountController::class, 'notifications'])->name('account.notifications');
    Route::post('/account/notifications/{id}/read', [CustomerAccountController::class, 'markNotificationAsRead'])->name('account.notifications.read');
    
    Route::get('/account/wishlist', [WishlistController::class, 'index'])->name('account.wishlist');
    Route::get('/account/profile', fn() => view('account.profile'))->name('account.profile');
    Route::post('/account/profile', [CustomerAccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::post('/account/password', [CustomerAccountController::class, 'updatePassword'])->name('account.password.update');
});

/*
|--------------------------------------------------------------------------
| Backoffice Admin Portal
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/dashboard/charts', [App\Http\Controllers\Admin\DashboardChartController::class, 'getChartData'])->name('dashboard.charts');

        // Notifications
        Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/mark-all-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
        Route::post('/notifications/{id}/read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');


        // Backups (Super Admin only for safety)
        Route::middleware('admin.role:admin')->group(function () {
            Route::get('/backups', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backups.index');
            Route::post('/backups', [\App\Http\Controllers\Admin\BackupController::class, 'create'])->name('backups.create');
            Route::get('/backups/{file}/download', [\App\Http\Controllers\Admin\BackupController::class, 'download'])->name('backups.download');
            Route::delete('/backups/{file}', [\App\Http\Controllers\Admin\BackupController::class, 'destroy'])->name('backups.destroy');
        });
        // 1. Product Manager (Products, Categories, Brands, Inventory)
        Route::middleware('admin.role:admin,product_manager')->group(function () {
            // Products
            Route::get('/products/export', [AdminProductController::class, 'export'])->name('products.export');
            Route::get('/products/import', [AdminProductController::class, 'showImport'])->name('products.import.form');
            Route::post('/products/import', [AdminProductController::class, 'import'])->name('products.import');
            Route::post('/products/bulk-action', [AdminProductController::class, 'bulkAction'])->name('products.bulk-action');
            Route::post('/products/{id}/duplicate', [AdminProductController::class, 'duplicate'])->name('products.duplicate');
            Route::post('/products/{id}/restore', [AdminProductController::class, 'restore'])->name('products.restore');
            Route::resource('products', AdminProductController::class);
            Route::post('/products/bulk-stock', [AdminProductController::class, 'bulkStockUpdate'])->name('products.bulk-stock');
            
            // Inventory
            Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
            Route::get('/inventory/logs', [AdminInventoryController::class, 'logs'])->name('inventory.logs');
            Route::get('/inventory/{product}/history', [AdminInventoryController::class, 'history'])->name('inventory.history');
            Route::post('/inventory/{product}/adjust', [AdminInventoryController::class, 'adjust'])->name('inventory.adjust');

            // Categories & Brands
            Route::resource('categories', AdminCategoryController::class);
            Route::resource('brands', AdminBrandController::class);
            Route::post('/brands/{brand}/toggle', [AdminBrandController::class, 'toggle'])->name('brands.toggle');
        });

        // 2. Order Manager & Support Agent (Orders, Shipping, Refunds, Returns)
        Route::middleware('admin.role:admin,order_manager,support_agent')->group(function () {
            Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
            Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
            Route::get('/orders/{id}/invoice', [AdminOrderController::class, 'printInvoice'])->name('orders.invoice');
            
            Route::get('/returns', [App\Http\Controllers\Admin\OrderReturnController::class, 'index'])->name('returns.index');
            Route::get('/returns/{id}', [App\Http\Controllers\Admin\OrderReturnController::class, 'show'])->name('returns.show');
            Route::post('/returns/{id}/status', [App\Http\Controllers\Admin\OrderReturnController::class, 'updateStatus'])->name('returns.status');
        });
        
        // 2b. Order Manager specifically (Shipping, Payments)
        Route::middleware('admin.role:admin,order_manager')->group(function () {
            Route::get('/shipping', [AdminShippingController::class, 'index'])->name('shipping.index');
            Route::post('/shipping', [AdminShippingController::class, 'store'])->name('shipping.store');
            Route::put('/shipping/{shipping}', [AdminShippingController::class, 'update'])->name('shipping.update');
            Route::post('/shipping/{shipping}/toggle', [AdminShippingController::class, 'toggle'])->name('shipping.toggle');
            Route::delete('/shipping/{shipping}', [AdminShippingController::class, 'destroy'])->name('shipping.destroy');

            Route::resource('shipping-zones', App\Http\Controllers\Admin\ShippingZoneController::class)->except(['create', 'show', 'edit']);
            Route::resource('shipping-zones.rates', App\Http\Controllers\Admin\ShippingRateController::class)->except(['create', 'show', 'edit']);
            Route::resource('couriers', App\Http\Controllers\Admin\CourierController::class)->except(['create', 'show', 'edit']);
            
            Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
            Route::post('/payments', [AdminPaymentController::class, 'update'])->name('payments.update');
        });

        // Shared: Order Manager, Support Agent, Marketing Manager (Customers)
        Route::middleware('admin.role:admin,order_manager,support_agent,marketing_manager')->group(function () {
            Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
            Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
        });

        // 3. Content Manager (Pages, Blog, Banners, Homepage, Media, SEO)
        Route::middleware('admin.role:admin,content_manager')->group(function () {
            Route::resource('guides', AdminGuideController::class);
            Route::post('/guides/{guide}/toggle', [AdminGuideController::class, 'toggle'])->name('guides.toggle');

            Route::resource('blog', App\Http\Controllers\Admin\PostController::class)->parameters(['blog' => 'post'])->except(['show']);

            Route::resource('pages', AdminPageController::class);
            Route::post('/pages/{page}/toggle', [AdminPageController::class, 'toggle'])->name('pages.toggle');

            Route::resource('homepage-builder', App\Http\Controllers\Admin\HomepageSectionController::class)->except(['show']);

            Route::resource('banners', App\Http\Controllers\Admin\BannerController::class)->except(['show']);
            Route::post('/banners/{banner}/toggle', [App\Http\Controllers\Admin\BannerController::class, 'toggle'])->name('banners.toggle');

            Route::get('/media', [AdminMediaController::class, 'index'])->name('media.index');
            Route::post('/media/upload', [AdminMediaController::class, 'upload'])->name('media.upload');
            Route::delete('/media', [AdminMediaController::class, 'destroy'])->name('media.destroy');
            Route::post('/media/rename', [AdminMediaController::class, 'rename'])->name('media.rename');
            Route::post('/media/metadata', [AdminMediaController::class, 'updateMetadata'])->name('media.metadata');
        });

        // 4. Marketing Manager (Coupons, Promotions, Reports, Campaign Data)
        Route::middleware('admin.role:admin,marketing_manager')->group(function () {
            Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');

            Route::resource('coupons', AdminCouponController::class);

            Route::post('/promotions/{id}/toggle', [AdminPromotionController::class, 'toggle'])->name('promotions.toggle');
            Route::resource('promotions', AdminPromotionController::class);
        });

        // 5. Support Agent (Tickets, Reviews, Questions)
        Route::middleware('admin.role:admin,support_agent')->group(function () {
            Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
            Route::post('/reviews/{review}/status', [AdminReviewController::class, 'updateStatus'])->name('reviews.updateStatus');
            Route::post('/reviews/{review}/feature', [AdminReviewController::class, 'toggleFeature'])->name('reviews.toggleFeature');
            Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

            Route::get('/questions', [App\Http\Controllers\Admin\ProductQuestionController::class, 'index'])->name('questions.index');
            Route::post('/questions/{question}/answer', [App\Http\Controllers\Admin\ProductQuestionController::class, 'answer'])->name('questions.answer');
            Route::post('/questions/{question}/toggle', [App\Http\Controllers\Admin\ProductQuestionController::class, 'toggleApproval'])->name('questions.toggle');
            Route::delete('/questions/{question}', [App\Http\Controllers\Admin\ProductQuestionController::class, 'destroy'])->name('questions.destroy');

            Route::get('/quotes', [AdminQuoteRequestController::class, 'index'])->name('quotes.index');
            Route::get('/quotes/{id}', [AdminQuoteRequestController::class, 'show'])->name('quotes.show');
            Route::post('/quotes/{id}/status', [AdminQuoteRequestController::class, 'updateStatus'])->name('quotes.update-status');

            Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
            Route::get('/contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
            Route::post('/contacts/{contact}/toggle-read', [AdminContactController::class, 'toggleRead'])->name('contacts.toggle-read');
            Route::post('/contacts/{contact}/notes', [AdminContactController::class, 'updateNotes'])->name('contacts.notes');
            Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
        });

        // Staff Users & Settings (Super Admin Only)
        Route::middleware('admin.role:super_admin')->group(function () {
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
            Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
            Route::post('/users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
            Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

            Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
            Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

            // Maintenance & Telemetry Operations
            Route::get('/maintenance', [AdminMaintenanceController::class, 'index'])->name('maintenance.index');
            Route::post('/maintenance/action', [AdminMaintenanceController::class, 'runAction'])->name('maintenance.action');
        });
    });
});
