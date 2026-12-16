<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AdminPortal\DashboardController;
use App\Http\Controllers\AdminPortal\CategoryManagerController;
use App\Http\Controllers\AdminPortal\ProductManagerController;
use App\Http\Controllers\AdminPortal\BannerManagerController;
use App\Http\Controllers\AdminPortal\SiteSettingsController;
use App\Http\Controllers\AdminPortal\QuotationManagerController;
use App\Http\Controllers\AdminPortal\LoginController;
use App\Http\Controllers\AdminPortal\ShippingRuleManagerController;
use App\Http\Controllers\AdminPortal\RoleManagerController;
use App\Http\Controllers\AdminPortal\AdminManagerController;
use App\Http\Controllers\BulkController;

/*
|--------------------------------------------------------------------------
| New Admin Portal Routes
|--------------------------------------------------------------------------
*/

Route::prefix('portal')->middleware('web')->group(function () {
    
    // Auth Routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('portal.login');
    Route::post('/login', [LoginController::class, 'login'])->name('portal.login.post');
    Route::post('/logout', [LoginController::class, 'logout'])->name('portal.logout');

    // Root redirect
    Route::get('/', function() {
        return redirect()->route('portal.dashboard');
    });

    Route::get('/test-route', function() {
        return "Portal is working!";
    });

    // Protected Routes
    Route::middleware(['auth:admin-session'])->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('portal.dashboard');

        // Brands
        Route::get('/brands', [\App\Http\Controllers\AdminPortal\BrandManagerController::class, 'index'])->name('portal.brands');
        Route::get('/brands/suggest', [\App\Http\Controllers\AdminPortal\BrandManagerController::class, 'suggest'])->name('portal.brands.suggest');
        Route::get('/brands/create', [\App\Http\Controllers\AdminPortal\BrandManagerController::class, 'create'])->name('portal.brands.create');
        Route::post('/brands/store', [\App\Http\Controllers\AdminPortal\BrandManagerController::class, 'store'])->name('portal.brands.store');
        Route::get('/brands/edit/{id}', [\App\Http\Controllers\AdminPortal\BrandManagerController::class, 'edit'])->name('portal.brands.edit');
        Route::post('/brands/update/{id}', [\App\Http\Controllers\AdminPortal\BrandManagerController::class, 'update'])->name('portal.brands.update');
        Route::delete('/brands/delete/{id}', [\App\Http\Controllers\AdminPortal\BrandManagerController::class, 'destroy'])->name('portal.brands.delete');

        // Categories
        Route::get('/categories', [CategoryManagerController::class, 'index'])->name('portal.categories');
        Route::get('/categories/suggest', [CategoryManagerController::class, 'suggest'])->name('portal.categories.suggest');
        Route::get('/categories/create', [CategoryManagerController::class, 'create'])->name('portal.categories.create');
        Route::post('/categories/store', [CategoryManagerController::class, 'store'])->name('portal.categories.store');
        Route::get('/categories/edit/{id}', [CategoryManagerController::class, 'edit'])->name('portal.categories.edit');
        Route::post('/categories/update/{id}', [CategoryManagerController::class, 'update'])->name('portal.categories.update');
        Route::delete('/categories/delete/{id}', [CategoryManagerController::class, 'destroy'])->name('portal.categories.delete');

        // Products
        Route::get('/products', [ProductManagerController::class, 'index'])->name('portal.products');
        Route::get('/products/suggest', [ProductManagerController::class, 'suggest'])->name('portal.products.suggest');
        Route::get('/products/create', [ProductManagerController::class, 'create'])->name('portal.products.create');
        Route::post('/products/store', [ProductManagerController::class, 'store'])->name('portal.products.store');
        Route::get('/products/edit/{id}', [ProductManagerController::class, 'edit'])->name('portal.products.edit');
        Route::post('/products/update/{id}', [ProductManagerController::class, 'update'])->name('portal.products.update');
        Route::delete('/products/delete/{id}', [ProductManagerController::class, 'destroy'])->name('portal.products.delete');
        Route::delete('/products/image-delete/{id}', [ProductManagerController::class, 'deleteImage'])->name('portal.products.image_delete');
        Route::post('/editor-upload', [ProductManagerController::class, 'editorUpload'])->name('portal.editor.upload');

        // Orders
        Route::get('/orders', [\App\Http\Controllers\AdminPortal\OrderManagerController::class, 'index'])->name('portal.orders');
        Route::get('/orders/{id}', [\App\Http\Controllers\AdminPortal\OrderManagerController::class, 'show'])->name('portal.orders.show');
        Route::post('/orders/{id}/update', [\App\Http\Controllers\AdminPortal\OrderManagerController::class, 'update'])->name('portal.orders.update');
        Route::post('/orders/{id}/payment-status', [\App\Http\Controllers\AdminPortal\OrderManagerController::class, 'updatePaymentStatus'])->name('portal.orders.payment_status');
        Route::delete('/orders/delete/{id}', [\App\Http\Controllers\AdminPortal\OrderManagerController::class, 'destroy'])->name('portal.orders.delete');

        // Users
        Route::get('/users/registered', [\App\Http\Controllers\AdminPortal\UserManagerController::class, 'registered'])->name('portal.users.registered');
        Route::get('/users/guest', [\App\Http\Controllers\AdminPortal\UserManagerController::class, 'guest'])->name('portal.users.guest');

        // Banners
        Route::get('/banners', [BannerManagerController::class, 'index'])->name('portal.banners');
        Route::get('/banners/create', [BannerManagerController::class, 'create'])->name('portal.banners.create');
        Route::post('/banners/store', [BannerManagerController::class, 'store'])->name('portal.banners.store');
        Route::get('/banners/edit/{id}', [BannerManagerController::class, 'edit'])->name('portal.banners.edit');
        Route::post('/banners/update/{id}', [BannerManagerController::class, 'update'])->name('portal.banners.update');
        Route::get('/banners/power-reset', [BannerManagerController::class, 'powerReset'])->name('portal.banners.reset');
        Route::delete('/banners/delete/{id}', [BannerManagerController::class, 'destroy'])->name('portal.banners.delete');

        // Site Settings
        Route::get('/settings', [SiteSettingsController::class, 'index'])->name('portal.settings');
        Route::post('/settings/update', [SiteSettingsController::class, 'update'])->name('portal.settings.update');

        // Quotations
        Route::get('/quotations', [QuotationManagerController::class, 'index'])->name('portal.quotations');
        Route::get('/quotations/create', [QuotationManagerController::class, 'create'])->name('portal.quotations.create');
        Route::post('/quotations/store', [QuotationManagerController::class, 'store'])->name('portal.quotations.store');
        Route::get('/quotations/search-products', [QuotationManagerController::class, 'searchProducts'])->name('portal.quotations.search_products');
        Route::get('/quotations/email-settings', [QuotationManagerController::class, 'emailSettings'])->name('portal.quotations.email_settings');
        Route::post('/quotations/test-email', [QuotationManagerController::class, 'testEmail'])->name('portal.quotations.test_email');
        Route::get('/quotations/{id}', [QuotationManagerController::class, 'show'])->name('portal.quotations.show');
        Route::get('/quotations/{id}/download-pdf', [QuotationManagerController::class, 'downloadPdf'])->name('portal.quotations.download_pdf');
        Route::post('/quotations/{id}/reply', [QuotationManagerController::class, 'reply'])->name('portal.quotations.reply');
        Route::delete('/quotations/{id}/delete', [QuotationManagerController::class, 'destroy'])->name('portal.quotations.delete');
        Route::delete('/quotations/bulk-delete', [QuotationManagerController::class, 'bulkDelete'])->name('portal.quotations.bulk_delete');

        // Attributes
        Route::get('/attributes', [\App\Http\Controllers\AdminPortal\AttributeManagerController::class, 'index'])->name('portal.attributes');
        Route::post('/attributes/store', [\App\Http\Controllers\AdminPortal\AttributeManagerController::class, 'store'])->name('portal.attributes.store');
        Route::delete('/attributes/delete/{id}', [\App\Http\Controllers\AdminPortal\AttributeManagerController::class, 'destroy'])->name('portal.attributes.delete');
        Route::post('/attributes/values/store', [\App\Http\Controllers\AdminPortal\AttributeManagerController::class, 'storeValue'])->name('portal.attributes.values.store');
        Route::delete('/attributes/values/delete/{id}', [\App\Http\Controllers\AdminPortal\AttributeManagerController::class, 'destroyValue'])->name('portal.attributes.values.delete');

        // Tax Rules & Shipping Rules
        Route::get('/tax-rules', [DashboardController::class, 'placeholder'])->name('portal.tax_rules');
        Route::get('/shipping-rules', [ShippingRuleManagerController::class, 'index'])->name('portal.shipping_rules');
        Route::get('/shipping-rules/create', [ShippingRuleManagerController::class, 'create'])->name('portal.shipping_rules.create');
        Route::post('/shipping-rules/store', [ShippingRuleManagerController::class, 'store'])->name('portal.shipping_rules.store');
        Route::get('/shipping-rules/edit/{id}', [ShippingRuleManagerController::class, 'edit'])->name('portal.shipping_rules.edit');
        Route::post('/shipping-rules/update/{id}', [ShippingRuleManagerController::class, 'update'])->name('portal.shipping_rules.update');
        Route::delete('/shipping-rules/delete/{id}', [ShippingRuleManagerController::class, 'destroy'])->name('portal.shipping_rules.delete');
        Route::get('/collections', [DashboardController::class, 'placeholder'])->name('portal.collections');
        Route::get('/bundle-deals', [DashboardController::class, 'placeholder'])->name('portal.bundle_deals');
        Route::get('/vouchers', [DashboardController::class, 'placeholder'])->name('portal.vouchers');
        Route::get('/flash-sales', [DashboardController::class, 'placeholder'])->name('portal.flash_sales');
        Route::get('/rating-reviews', [DashboardController::class, 'placeholder'])->name('portal.rating_reviews');
        Route::get('/subscribers', [\App\Http\Controllers\AdminPortal\CommunicationController::class, 'subscribers'])->name('portal.subscribers');
        Route::get('/email-formats', [\App\Http\Controllers\AdminPortal\CommunicationController::class, 'emailFormats'])->name('portal.email_formats');
        Route::get('/pages', [\App\Http\Controllers\AdminPortal\ContentManagerController::class, 'pages'])->name('portal.pages');
        // Home Slider
        Route::get('/home-slider', [\App\Http\Controllers\AdminPortal\HomeSliderManagerController::class, 'index'])->name('portal.home_slider');
        Route::get('/home-slider/create', [\App\Http\Controllers\AdminPortal\HomeSliderManagerController::class, 'create'])->name('portal.home_slider.create');
        Route::post('/home-slider/store', [\App\Http\Controllers\AdminPortal\HomeSliderManagerController::class, 'store'])->name('portal.home_slider.store');
        Route::get('/home-slider/edit/{id}', [\App\Http\Controllers\AdminPortal\HomeSliderManagerController::class, 'edit'])->name('portal.home_slider.edit');
        Route::post('/home-slider/update/{id}', [\App\Http\Controllers\AdminPortal\HomeSliderManagerController::class, 'update'])->name('portal.home_slider.update');
        Route::delete('/home-slider/delete/{id}', [\App\Http\Controllers\AdminPortal\HomeSliderManagerController::class, 'destroy'])->name('portal.home_slider.delete');

        Route::get('/footer-links', [\App\Http\Controllers\AdminPortal\ContentManagerController::class, 'footerLinks'])->name('portal.footer_links');
        Route::get('/header-links', [\App\Http\Controllers\AdminPortal\ContentManagerController::class, 'headerLinks'])->name('portal.header_links');
        Route::get('/site-features', [\App\Http\Controllers\AdminPortal\ContentManagerController::class, 'siteFeatures'])->name('portal.site_features');
        Route::get('/site-features/edit/{id}', [\App\Http\Controllers\AdminPortal\ContentManagerController::class, 'editSiteFeature'])->name('portal.site_features.edit');
        Route::post('/site-features/update/{id}', [\App\Http\Controllers\AdminPortal\ContentManagerController::class, 'updateSiteFeature'])->name('portal.site_features.update');
        Route::get('/sitemap', [\App\Http\Controllers\AdminPortal\ContentManagerController::class, 'sitemap'])->name('portal.sitemap');
        Route::post('/sitemap/update', [\App\Http\Controllers\AdminPortal\ContentManagerController::class, 'updateSitemap'])->name('portal.sitemap.update');
        Route::get('/custom-scripts', [\App\Http\Controllers\AdminPortal\ContentManagerController::class, 'customScripts'])->name('portal.custom_scripts');

        // Instagram Post
        Route::get('/instagram-post/create', [\App\Http\Controllers\AdminPortal\InstagramPostController::class, 'create'])->name('portal.instagram_post.create');
        Route::get('/instagram-post/search-products', [\App\Http\Controllers\AdminPortal\InstagramPostController::class, 'searchProducts'])->name('portal.instagram_post.search_products');
        Route::get('/instagram-post/product/{id}', [\App\Http\Controllers\AdminPortal\InstagramPostController::class, 'productData'])->name('portal.instagram_post.product_data');

        // Datasheet
        Route::get('/datasheet/create', [\App\Http\Controllers\AdminPortal\InstagramPostController::class, 'createDatasheet'])->name('portal.datasheet.create');
        Route::post('/datasheet/generate', [\App\Http\Controllers\AdminPortal\InstagramPostController::class, 'generateDatasheet'])->name('portal.datasheet.generate');
        // Bulk Upload
        Route::get('/bulk-upload', [BulkController::class, 'index'])->name('portal.bulk_upload');
        Route::get('/bulk-upload/export', [BulkController::class, 'exportData'])->name('portal.bulk_upload.export');
        Route::post('/bulk-upload/import', [BulkController::class, 'importData'])->name('portal.bulk_upload.import');
        // Roles & Permissions
        Route::get('/roles-permissions', [RoleManagerController::class, 'index'])->name('portal.roles_permissions');
        Route::get('/roles/create', [RoleManagerController::class, 'create'])->name('portal.roles.create');
        Route::post('/roles/store', [RoleManagerController::class, 'store'])->name('portal.roles.store');
        Route::get('/roles/edit/{id}', [RoleManagerController::class, 'edit'])->name('portal.roles.edit');
        Route::post('/roles/update/{id}', [RoleManagerController::class, 'update'])->name('portal.roles.update');
        Route::delete('/roles/delete/{id}', [RoleManagerController::class, 'destroy'])->name('portal.roles.delete');

        // Admins & Vendors
        Route::get('/admins-vendors', [AdminManagerController::class, 'index'])->name('portal.admins_vendors');
        Route::get('/admins/create', [AdminManagerController::class, 'create'])->name('portal.admins.create');
        Route::post('/admins/store', [AdminManagerController::class, 'store'])->name('portal.admins.store');
        Route::get('/admins/edit/{id}', [AdminManagerController::class, 'edit'])->name('portal.admins.edit');
        Route::post('/admins/update/{id}', [AdminManagerController::class, 'update'])->name('portal.admins.update');
        Route::delete('/admins/delete/{id}', [AdminManagerController::class, 'destroy'])->name('portal.admins.delete');
        Route::get('/withdrawals', [\App\Http\Controllers\AdminPortal\FinanceManagerController::class, 'index'])->name('portal.withdrawals');
        
        // Live Chat
        Route::middleware(['portal.permission:chat.view'])->group(function() {
            Route::get('/chat', function() {
                return view('admin.chat');
            })->name('portal.chat');
    
            Route::prefix('chat-api')->group(function() {
                Route::get('conversations', [ChatController::class, 'listConversations']);
                Route::post('reply', [ChatController::class, 'adminReply']);
                Route::post('resolve/{conversationId}', [ChatController::class, 'markResolved']);
                Route::post('read/{conversationId}', [ChatController::class, 'markAsRead']);
                Route::delete('delete/{conversationId}', [ChatController::class, 'destroy']);
            });
        });
    });

});
