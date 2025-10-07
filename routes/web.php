<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\ClearCacheController;
use App\Http\Controllers\SitmapController;
Route::get('/preview-email', function () {
    $order = App\Models\Reservation::where('id',82)->with('hall', 'pending_vendor')->first();

    $extras = $order->products;
        $end_time = \Carbon\Carbon::parse($order->start_time)->addHours($order->duration_hours)->format('H:i');
    $type="new";
        $data = [
            'order' => $order,
            'extras' => $extras,
            'end_time' => $end_time,
            'type' => $type,
        ];

    return view('emails.admin_vendor_reservation_confirmed', $data);
});

Route::get('/generate-sitemap', SitmapController::class)->name('generateSitemap');
Route::get('/clear-cache', ClearCacheController::class);

Route::get('/clear-compiled', function() {
    $exitCode = Artisan::call('clear-compiled');
    // return what you want
});

Route::get('/storage-link', function () {
/*    $targetFolder = base_path().'/storage/app/public';
    $linkFolder = $_SERVER['DOCUMENT_ROOT'].'/storage';
    symlink($targetFolder, $linkFolder); 
*/
    Artisan::call('storage:link');
});

use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\Site\UserController;
use App\Http\Controllers\Site\VendorController;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\Site\ReservationController;
// web.php
Route::post('/upload-image', [HomeController::class, 'upload']);
Route::get('vendor/reservations/export', [ReservationController::class, 'exportPdf'])
    ->name('vendor.reservations.export');
Route::put('vendor/reservations/{id}/status', [ReservationController::class, 'updateStatus'])
    ->name('vendor.reservations.updateStatus');

Route::group(['middleware' => ['csp','lang','check.blocked']], function () {   
        Route::get('/change-language/{lang}', function ($lang) {
            $availableLangs = ['ar', 'en'];

            if (!in_array($lang, $availableLangs)) {
                abort(404);
            }

            session()->put('locale', $lang);
            app()->setLocale($lang);

            return redirect()->back();
        })->name('change-language');
        Route::get('/autocomplete-products', [HomeController::class, 'autocomplete'])->name('products.autocomplete');
        Route::view('/join-vendor', 'site.join-vendor')->name('join-vendor');
        Route::post('vendors/store', [VendorController::class,'storeVendor'])->name('vendor.store');

        Route::get('/',[HomeController::class,'home'])->name('home');
        Route::get('/helperpages/{link}',[HomeController::class,'pages'])->name('pages');
        Route::get('/contact-us',[HomeController::class,'contactus'])->name('contactus');
        Route::get('/about-us',[HomeController::class,'aboutus'])->name('aboutus');

        Route::post('/store-contact',[HomeController::class,'storeContact'])->name('storeContact');
        Route::post('/subscriber-store',[HomeController::class,'storeSubscriber'])->name('subscriber.store');
        Route::get('/blogs',[HomeController::class,'blogs'])->name('blogs');
        Route::get('/blogs/{slug}',[HomeController::class,'blogsingle'])->name('site.blogs.show');

        Route::get('/clubs',[ProductController::class,'products'])->name('clubs');
        Route::get('/clubs/{slug}/{type?}',[ProductController::class,'productSingle'])->name('product-single');
        Route::post('/clubs/filter', [ProductController::class,'product_filter'])->name('product.filter');
        Route::get('/reservations-getReservedSlots', [ReservationController::class, 'getReservedSlots'])->name('users.reservations.getReservedSlots');
        Route::get('/reservations/available-halls', [ReservationController::class, 'getAvailableHalls'])->name('users.reservations.getAvailableHalls');
        Route::get('/reservations/by-date', [ReservationController::class, 'getByDate'])->name('reservations.byDate');

        Route::post('/clubs/remove_query_params', [ProductController::class,'remove_query_params'])->name('remove_query_params');
            Route::post('installment/calculator', [ProductController::class,'calculator']);
        Route::view('/forgot-password', 'site.auth.forgot-password')->name('site.forgot-password');
        Route::post('forgot-password',[UserController::class,'sendResetOtp'])->name('password.mobile');
        // Route::get('reset-password', [UserController::class, 'showResetForm'])
        //     ->name('password.reset');
        // Route::post('reset-password', [UserController::class, 'reset'])
        //     ->name('password.update');
Route::post('/password/mobile/reset', [ForgotPasswordController::class, 'resetPassword'])->name('password.mobile.reset');
// Route::get('/password/mobile/reset', [ForgotPasswordController::class, 'showResetForm'])->name('password.mobile.reset.form');
Route::get('reset-password/get-data', [UserController::class, 'showResetForm'])->name('password.reset.form');
Route::post('reset-password', [UserController::class, 'resetPassword'])->name('password.reset');

Route::get('/password/mobile/verify', [UserController::class, 'showVerifyOtpForm'])->name('password.mobile.verify.form');
Route::post('/password/mobile/verify', [UserController::class, 'verifyOtp'])->name('password.mobile.verify');


    Route::group(['middleware' => 'guest:web'], function () {
Route::get('/session/register-mobile', function () {
    return response()->json([
        'register_mobile' => session()->get('register_mobile')
    ]);
})->name('session.register_mobile');
Route::get('/session/email-reset', function () {
    return response()->json([
        'email_reset' => session()->get('email_reset')
    ]);
})->name('session.email_reset');

        Route::post('/clientSignup',[UserController::class,'clientSignup'])->name('clientSignup');
        Route::post('/clientSignin',[UserController::class,'clientSignin'])->name('clientSignin');
        Route::post('/update_password_profile',[UserController::class,'update_password_profile'])->name('update_password_profile');
        Route::post('/verify/mobile', [UserController::class, 'verifyMobileCode'])->name('verify.mobile.code');
        Route::post('/resend/mobile-code', [UserController::class, 'resendMobileCode'])->name('resend.mobile.code');
        Route::get('/verify-otp', function () {
            return view('site.auth.verify-otp');
        })->name('site.verify-otp');
        Route::get('/otp', function () {
            $mobile=  session()->get('register_mobile');
            if(\App\Models\User::whereNotNull('mobile_code')->where('mobile', $mobile)->first()){
                return view('site.auth.verify-otp');
            }else{
                return redirect()->route('register');
            }
        })->name('site.otp');
        Route::get('/changePassword', function () {
            $mobile=  session()->get('forget_mobile');
            if(\App\Models\User::whereNotNull('mobile_verified_at')->where('mobile', $mobile)->first()){
                return view('site.auth.changePassword');
            }else{
                return redirect()->route('forget.otp');
            }
        })->name('site.changePassword');


    });


    Route::group(['middleware' => 'auth:web'], function () {
        Route::get('/check-new-messages', [MessageController::class, 'checkNewMessages']);
        Route::post('/mark-notifications-read', [MessageController::class, 'markNotificationsAsRead']);
        Route::get('/wishlist/add/{id}',[UserController::class,'addwish'])->name('user-wishlist-add');
        Route::post('/addcart/{id}',[UserController::class,'addCart'])->name('product.cart.add');
        Route::post('/add/cart',[UserController::class,'addInstallementToCart']);

        Route::get('/profile',[UserController::class,'profile'])->name('profile');
        Route::get('/profile/{user}/user-address',[UserController::class,'userAddress'])->name('user-address');
        Route::post('profile-update', [UserController::class,'update_profile'])->name('user.update_profile');
        Route::post('photo-update', [UserController::class,'update_photo'])->name('edit-photo');
        Route::get('/change-password',[UserController::class,'changePassword'])->name('change-password'); 
        Route::post('update-password', [UserController::class,'update_password_profile'])->name('update-password-profile');
        Route::get('/favorites',[UserController::class,'favorites'])->name('favorites'); 
        Route::post('/favorite/remove', [UserController::class, 'remove'])->name('favorite.remove');
        Route::get('/notifications',[UserController::class,'notifications'])->name('notifications'); 
        Route::post('/ulogout', [UserController::class,'ulogout'])->name('ulogout');  
        Route::get('/my-orders',[UserController::class,'myOrders'])->name('myOrders'); 

        Route::post('/my-orders/{order}/send',[UserController::class,'sendEditOrder'])->name('users.orders.edit'); 
        Route::post('/my-orders/{order}/send-cancel',[UserController::class,'sendCancelOrder'])->name('users.orders.cancel'); 

        Route::get('/track-order/{id}',[UserController::class,'trackOrders'])->name('trackOrders'); 
        Route::post('/orders/{order}',[UserController::class,'changeStatus'])->name('orders.changeStatus'); 
        Route::get('/my-products',[UserController::class,'userproducts'])->name('userproducts'); 
        
        Route::view('/vendor-club', 'site.vendors.club')->name('vendor-club');
        Route::put('vendors/update-club/{club}', [VendorController::class,'updateClub'])->name('vendor.updateClub');

        Route::view('/vendor-reservations', 'site.vendors.reservations')->name('vendor-reservations');
        Route::view('/vendor-dashboard', 'site.vendors.dashboard')->name('vendor-dashboard');
        Route::post('/packages/renew/{id}', [VendorController::class, 'renew'])->name('packages.renew');
        Route::post('/profile/update-most-review', [VendorController::class, 'updateMostReviewedAd'])->name('profile.updateMostReview');



        Route::post('/reservations-store', [ReservationController::class, 'store'])->name('users.reservations.store');
        Route::delete('/users/reservations/{id}', [ReservationController::class, 'destroy'])->name('users.reservations.destroy');
        Route::put('/my-updateDate',[ReservationController::class,'updateDate'])->name('users.orders.updateDate'); 
        Route::put('/my-cancelDate',[ReservationController::class,'cancelDate'])->name('users.orders.cancelDate'); 


    });

});
