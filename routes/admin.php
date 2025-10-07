<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\SettingsController;
use App\Http\Controllers\Dashboard\RolesController;
use App\Http\Controllers\Dashboard\BannerController;
use App\Http\Controllers\Dashboard\HallController;
use App\Http\Controllers\Dashboard\BlogController;
use App\Http\Controllers\Dashboard\UserRateController;
use App\Http\Controllers\Dashboard\HallDiscountController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\RequestController;
use App\Http\Controllers\Dashboard\FinancialTransactionController;
use App\Http\Controllers\Dashboard\ContactController;
use App\Http\Controllers\Dashboard\SubscriberController;
use App\Http\Controllers\Dashboard\MessageController;
use App\Http\Controllers\Dashboard\ReferralController;
use App\Http\Controllers\Dashboard\TransactionController;
use App\Http\Controllers\Dashboard\ReservationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\ReportController;
use App\Http\Controllers\Dashboard\FcmNotificationsController;
use App\Http\Controllers\Dashboard\PageController;
use App\Http\Controllers\Dashboard\BrandController;
use App\Http\Controllers\Dashboard\PendingVendorController;
use App\Http\Controllers\Dashboard\LocationController;
use App\Http\Controllers\Dashboard\WalletController;
use App\Http\Controllers\Dashboard\OrderReturnController;
use App\Http\Controllers\Dashboard\AboutController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\LoyaltyRuleController;


Route::prefix('locations')->group(function () {
    Route::get('/cities/{governorate_id}', [LocationController::class, 'getCities']);
    Route::get('/districts/{city_id}', [LocationController::class, 'getDistricts']);
});
Route::post('/admin/ajax_to_get_car_models_by_car_brand_id', [ProductController::class,'get_car_models_by_car_brand_id']);
Route::post('/admin/ajax_to_get_car_categorys_by_car_model_id', [ProductController::class,'get_car_categorys_by_car_model_id']);

Route::get('/change-language/{lang}', [HomeController::class,'changeLang']);
 // Invoice routes
        Route::get('/products/{id}/price', function ($id) {
            $product = \App\Models\Product::find($id);
            return response()->json(['price' => $product ? $product->realprice : 0]);
        });
Route::group(['prefix' => 'admin', 'middleware' => ['lang','csp']], function () {

    Route::get('/login', [HomeController::class, 'loginPage'])->name('dashboard.login')->middleware('adminGuest');
    Route::post('/signin', [HomeController::class, 'signin'])->name('admin.login')->middleware(['adminGuest','throttle:3,1']);
    Route::get('/signin', function () {
        return redirect()->route('dashboard.login');
    });

    Route::get('/vendors/{vendor}/subscription-report', [HomeController::class, 'exportVendorSubscriptionReport'])->name('admin.vendors.subscription.report');

    Route::group([ 'middleware' => 'IsAdmin'], function () {
        Route::get("/videos/how-to-use", function(){
           return view("admin.up_videos");
        });
        
        Route::post('/clear-cache/store-created', function () {
            Cache::forget('store_created');
            return response()->json(['message' => 'Cache cleared']);
        })->name('cache.clear.store_created');

        
        Route::post('/clear-cache/vendor_created', function () {
            Cache::forget('vendor_created');
            return response()->json(['message' => 'Cache cleared']);
        })->name('cache.clear.vendor_created');

       
        Route::prefix('invoices')->group(function () {
            // Show form to create an invoice
                Route::post('/invoices/storeTemplate', [InvoiceController::class, 'storeTemplate'])->name('invoices.storeTemplate');
            Route::get('/create', [InvoiceController::class, 'create'])->name('invoices.create');
            // Store the invoice
            Route::post('/', [InvoiceController::class, 'store'])->name('invoices.store');
            // Show a single invoice
            Route::get('/{id}', [InvoiceController::class, 'show'])->name('invoices.show');
            // Generate and download invoice PDF
            Route::get('/{id}/pdf/{templateId}', [InvoiceController::class, 'generatePDF'])->name('invoices.generatePDF');
        });

        Route::resource('locations', LocationController::class);
        Route::delete('locationsDeleteAll', [LocationController::class,'deleteAll'])->name('locations.deleteAll');


        Route::get('/check-new-messages', [MessageController::class, 'checkNewMessages']);
        Route::post('/mark-notifications-read', [MessageController::class, 'markNotificationsAsRead']);
        Route::post('model-sortable',[HomeController::class,'updateColumns'])->name('modelSortable');

        Route::get('/adminLogout', [HomeController::class, 'adminLogout']);
        Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
        Route::get('/notifications', [HomeController::class, 'notifications']);
        Route::put('/read/{id}', [HomeController::class, 'read'])->name('read_notify');
        Route::post('/change-password', [HomeController::class, 'changePassword'])->name('changePassword');

        Route::get('/settings', [SettingsController::class, 'index']);
        Route::get('/settings/basic', [SettingsController::class, 'basic'])->name('settings.basic');
        Route::put('/settings/update', [SettingsController::class, 'update'])->name('settings.updateSetting');
        Route::get('/settings/restore-data', [SettingsController::class, 'restoreData'])->name('settings.restoreData');
        Route::get('/settings/restore-data/{q}', [SettingsController::class, 'restoreDataValue'])->name('settings.restoreData.data');
 
        Route::get('/settings/website-pages', [SettingsController::class, 'websitePages'])->name('settings.websitePages');
        Route::get('/settings/website-pages/{control}', [SettingsController::class, 'websitePagesValue'])->name('settings.websitePages.data');
        Route::put('/settings/update-landing', [SettingsController::class, 'updateLanding'])->name('settings.updateLanding');

        Route::get('/settings/working-hours', [SettingsController::class, 'workingHours'])->name('settings.workingHours');
        Route::put('/settings/working-hours/update/{id}', [SettingsController::class, 'updateWorkingHours'])->name('settings.updateWorkingHours');
        Route::get('/settings/seo', [SettingsController::class, 'seoPage'])->name('settings.seo');
        Route::put('/settings/update-seo', [SettingsController::class, 'updateSeo'])->name('settings.updateSeo');
        Route::get('/settings/sending-notifications', [SettingsController::class, 'sendingNotifications'])->name('sending_notifications.index');
        Route::get('/settings/activity-logs', [SettingsController::class, 'activityLogs'])->name('settings.activityLogs');
        Route::get('/settings/invoice-template', [SettingsController::class, 'invoiceTemplate'])->name('settings.invoiceTemplate');
        Route::post('/invoices/storeTemplate', [SettingsController::class, 'storeTemplate'])->name('invoices.storeTemplate');

        Route::resource('/roles', RolesController::class);
        Route::delete('rolesDeleteAll', [RolesController::class,'deleteAll'])->name('roles.deleteAll');
        Route::resource('/fcm_notifications', FcmNotificationsController::class);

        // -------------------------------New Routes-------------------------------
        Route::resource('/banners', BannerController::class);
        Route::delete('bannersDeleteAll', [BannerController::class,'deleteAll'])->name('banners.deleteAll');

        Route::post('bannerchangeStatus/{banner}', [BannerController::class,'changeStatus'])->name('banners.changeStatus');

        Route::resource('coupons', CouponController::class);
        Route::delete('couponsDeleteAll', [CouponController::class,'deleteAll'])->name('coupons.deleteAll');
        Route::post('change-admin-status/{coupon}', [CouponController::class,'changeAdminStatus'])->name('coupons.changeAdminStatus');
        Route::post('/coupons/{id}/approve', [CouponController::class, 'approve'])->name('coupons.approve');
        Route::post('/coupons/{id}/reject', [CouponController::class, 'reject'])->name('coupons.reject');

        Route::resource('/halls', HallController::class);
        Route::delete('hallsDeleteAll', [HallController::class,'deleteAll'])->name('halls.deleteAll');
        Route::post('hallchangeInHome/{hall}', [HallController::class,'changeInHome'])->name('halls.changeInHome');
        Route::post('hallchangeStatus/{hall}', [HallController::class,'changeStatus'])->name('halls.changeStatus');
        Route::get('/halls/{hall}/bookings', [HallController::class, 'getBookings'])->name('halls.bookings');

        Route::resource('/hall_discounts', HallDiscountController::class);
        Route::delete('hall_discountsDeleteAll', [HallDiscountController::class,'deleteAll'])->name('hall_discounts.deleteAll');
        Route::post('hall_discountchangeInHome/{hall_discount}', [HallDiscountController::class,'changeInHome'])->name('hall_discounts.changeInHome');
        Route::post('hall_discountchangeStatus/{hall_discount}', [HallDiscountController::class,'changeStatus'])->name('hall_discounts.changeStatus');

        Route::resource('/categorys', CategoryController::class);
        Route::delete('categorysDeleteAll', [CategoryController::class,'deleteAll'])->name('categorys.deleteAll');

        Route::resource('/loyalty_rules', LoyaltyRuleController::class);
        Route::delete('loyalty_rulesDeleteAll', [LoyaltyRuleController::class,'deleteAll'])->name('loyalty_rules.deleteAll');
        Route::get('loyalty_rules/{loyalty_rule}/rewards', [LoyaltyRuleController::class,'rewards'])->name('loyalty_rules.rewards');

        Route::resource('/user_rates', UserRateController::class);
        Route::delete('user_ratesDeleteAll', [UserRateController::class,'deleteAll'])->name('user_rates.deleteAll');
        Route::post('user_ratechangeStatus/{user_rate}', [UserRateController::class,'changeStatus'])->name('user_rates.changeStatus');


        Route::resource('/brands', BrandController::class);
        Route::delete('brandsDeleteAll', [BrandController::class,'deleteAll'])->name('brands.deleteAll');
        Route::post('brandchangeInHome/{brand}', [BrandController::class,'changeInHome'])->name('brands.changeInHome');
        Route::post('brandchangeStatus/{brand}', [BrandController::class,'changeStatus'])->name('brands.changeStatus');


        Route::resource('/blogs', BlogController::class);
        Route::delete('blogsDeleteAll', [BlogController::class,'deleteAll'])->name('blogs.deleteAll');
        Route::post('blogchangeStatus/{blog}', [BlogController::class,'changeStatus'])->name('blogs.changeStatus');

        Route::resource('/pending_vendors', PendingVendorController::class);
        Route::delete('pending_vendorsDeleteAll', [PendingVendorController::class,'deleteAll'])->name('pending_vendors.deleteAll');
        Route::put('pending_vendorchangeStatus/{pending_vendor}', [PendingVendorController::class,'changeStatus'])->name('pending_vendors.changeStatus');
        Route::post('pending_vendorchangeVisible/{pending_vendor}', [PendingVendorController::class,'changeVisible'])->name('pending_vendors.changeVisible');

        Route::post('/pending_vendors/{id}/accept-package', [PendingVendorController::class, 'acceptPackage'])->name('pending_vendors.accept_package');
        Route::post('/pending_vendors/{id}/reject-package', [PendingVendorController::class, 'rejectPackage'])->name('pending_vendors.reject_package');
        Route::get('/subscriptions/pending', [PendingVendorController::class, 'pending'])->name('subscriptions.pending');
        Route::post('/vendor/{id}/renew', [PendingVendorController::class, 'renewFromAdmin'])->name('vendors.renew');
        Route::put('/vendor/{pending_vendor}/update-images', [PendingVendorController::class, 'updateClubImages'])->name('vendors.update-images');
        Route::post('/pending_vendors/image/delete', [PendingVendorController::class, 'deleteImage'])->name('vendors.image.delete');
        Route::post('/pending_vendors/{pending_vendor}/link-account', [PendingVendorController::class, 'linkAccount'])->name('vendors.linkAccount');
        Route::put('/clubs/update-special', [PendingVendorController::class, 'updateSpecial'])->name('vendors.updateSpecial');

        Route::resource('/abouts', AboutController::class);
        Route::delete('aboutsDeleteAll', [AboutController::class,'deleteAll'])->name('abouts.deleteAll');
        Route::post('aboutchangeStatus/{about}', [AboutController::class,'changeStatus'])->name('abouts.changeStatus');

        Route::resource('/users', UserController::class);
        Route::delete('usersDeleteAll', [UserController::class,'deleteAll'])->name('users.deleteAll');
        Route::delete('userAddressDelete/{id}', [UserController::class,'userAddressDelete'])->name('useraddresses.destroy');
        Route::delete('userWishlistsDelete/{id}', [UserController::class,'userWishlistsDelete'])->name('userwishlists.destroy');
        Route::get('/users/show_overall_rate/{user}', [UserController::class,'showOverallRate'])->name('showOverallRate');
        Route::post('userchangeInHome/{user}', [UserController::class,'changeInHome'])->name('users.changeInHome');
        
        Route::post('/users/block', [UserController::class, 'blockClient'])->name('users.block');
        Route::post('/users/copy-review-link', [UserController::class, 'copyReviewLink'])->name('users.copyReviewLink');
        Route::put('userchangeStatus/{user}', [UserController::class,'changeStatus'])->name('users.changeStatus');

        Route::post('/update-tracker/{order}', [ReservationController::class, 'updatetracker'])->name('reservations.update_tracker');
        Route::delete('/order-trackers/{id}', [ReservationController::class, 'destroyTracker'])->name('order-trackers.destroy');
        Route::post('/orders/assign', [ReservationController::class, 'assignOrders'])->name('orders.assign');

        Route::resource('/reservations', ReservationController::class);
        Route::delete('reservationsDeleteAll', [ReservationController::class,'deleteAll'])->name('reservations.deleteAll');;

        Route::put('reservations-update-result', [ReservationController::class,'updateResult'])->name('reservations.updateResult');;

        Route::get('download-pdf', [ReservationController::class,'downloadInvoice'])->name('download-pdf');
        Route::get('print-pdf', [ReservationController::class,'print_fatora'])->name('print-pdf');
        Route::post('/reservationsDetail/{id}/restore', [ReservationController::class, 'restore'])->name('reservations.restore');
        Route::post('/reservations/update-assign-to', [ReservationController::class, 'updateAssignTo'])->name('reservations.updateAssignTo');
        Route::post('/reservations/updateStatus', [ReservationController::class, 'updateStatus'])->name('reservations.updateStatus'); 
        Route::post('/reservations/update-notes-to-order', [ReservationController::class, 'updateNotesToOrder'])->name('reservations.updateNotesToOrder');
        Route::post('/reservations/apply-discount/{order}', [ReservationController::class, 'applyDiscount'])->name('reservations.applyDiscount');
        Route::post('/fetch-shipping', [ReservationController::class, 'fetchShipping']);
        Route::post('/fetch-capacitys', [ReservationController::class, 'fetchCapacity']);
        Route::post('/fetch-prices', [ReservationController::class, 'fetchPrice']);
        Route::post('/reservations/update-status', [ReservationController::class, 'updateStatus'])->name('reservations.update_status');
        Route::post('/reservations/assign', [ReservationController::class, 'assignreservations'])->name('reservations.assign');

        Route::resource('/requests', RequestController::class);
        Route::delete('requestsDeleteAll', [RequestController::class,'deleteAll']);
        Route::get('generate-pdf', [RequestController::class,'pdfview'])->name('generate-pdf');
        Route::post('change_reservation_status', [RequestController::class,'changeReservationStatus'])->name('change_reservation_status');
        

        Route::get('reservations/{id}/review', [ReservationController::class,'orderReview'])->name('reservations.review');
        Route::post('process/{return}', [OrderReturnController::class,'process'])->name('store.returns.process');

        Route::resource('/pages', PageController::class);
        Route::delete('pagesDeleteAll', [PageController::class,'deleteAll'])->name('pages.deleteAll');
        Route::post('pagechangeStatus/{page}', [PageController::class,'changeStatus'])->name('pages.changeStatus');

        Route::resource('/contacts', ContactController::class);
        Route::delete('contactsDeleteAll', [ContactController::class,'deleteAll'])->name('contacts.deleteAll');
        Route::post('/send_email/{contact}', [ContactController::class,'send_email'])->name('contacts.send_email');
        Route::post('contactchangeStatus/{contact}', [ContactController::class,'changeStatus'])->name('contacts.changeStatus');

        Route::resource('/products', ProductController::class);
        Route::delete('productsDeleteAll', [ProductController::class,'deleteAll'])->name('products.deleteAll');
        Route::post('/fetch-subcategory', [ProductController::class, 'fetchSubcategory']);
        Route::post('productcloneProduct/{product}', [ProductController::class,'cloneProduct'])->name('products.cloneProduct');

        Route::post('productchangeStatus/{product}', [ProductController::class,'changeStatus'])->name('products.changeStatus');
        Route::get('product_reviews', [ProductController::class,'productReviews'])->name('products.reviews');
        Route::delete('product_reviewsDeleteAll', [ProductController::class,'productReviewsdeleteAll']);
        Route::post('product_reviewstoggleStatus/{product}', [ProductController::class,'productReviewstoggleStatus'])->name('product_reviews.toggleStatus');
        Route::post('toggleStatus/{product}', [ProductController::class,'toggleStatus'])->name('products.toggleStatus');
        Route::delete('product_reviews/{product}', [ProductController::class,'productReviewDelete'])->name('product_reviews.destroy');

        Route::get('product_wishlists', [ProductController::class,'productWishlists'])->name('products.wishlists');
        Route::delete('product_wishlistsDeleteAll', [ProductController::class,'productWishlistsdeleteAll']);
        Route::delete('product_wishlists/{product}', [ProductController::class,'productWishlistDelete'])->name('product_wishlists.destroy');

        Route::post('projects/media', [ProductController::class, 'storeMedia'])->name('projects.storeMedia');
        Route::post('/product/image/delete', [ProductController::class, 'deleteImage'])->name('product.image.delete');


        Route::post('/productsDetail/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
        Route::post('/product/image/delete', [ProductController::class, 'deleteImage'])->name('product.image.delete');

        Route::resource('/subscribers', SubscriberController::class);
        Route::delete('subscribersDeleteAll', [SubscriberController::class,'deleteAll'])->name('subscribers.deleteAll');
        Route::post('send-subscriber-email', [SubscriberController::class,'sendSubscriberEmail'])->name('sendSubscriberEmail');

        Route::get('/financial_transactions', [FinancialTransactionController::class,'index'])->name('financial_transactions.index');

        Route::get('generate-financial-pdf', [FinancialTransactionController::class,'financialpdfview'])->name('generate-financial-pdf');


        Route::get('/referrals', [ReferralController::class, 'index'])->name('referrals.index');
        Route::post('/referrals/store', [ReferralController::class, 'store'])->name('referrals.store');
        Route::post('/referrals/add-points', [ReferralController::class, 'addPoints'])->name('referrals.add-points');
      
        Route::get('/transactions', TransactionController::class)->name('transactions.index');


        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/sales/{period}', [ReportController::class, 'getSales'])->name('reports.sales');
        Route::get('/reports/vendors/{period}', [ReportController::class, 'getVendors'])->name('reports.vendors');
        Route::get('/reports/brands/{period}', [ReportController::class, 'getBrands'])->name('reports.brands');
        Route::get('/reports/users/{period}', [ReportController::class, 'getUsers'])->name('reports.users');
        Route::get('/reports/products/{period}', [ReportController::class, 'getProducts'])->name('reports.products');
        Route::get('/reports/stores/{period}', [ReportController::class, 'getStores'])->name('reports.stores');



        Route::get('/wallet', [WalletController::class, 'show']); // عرض المحفظة
        Route::post('/wallet/deposit', [WalletController::class, 'deposit']); // إضافة أموال
        Route::post('/wallet/withdraw', [WalletController::class, 'withdraw']); // سحب أموال

    });
});