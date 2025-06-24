<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */



Route::prefix('v1')->namespace('Api')->group(function () {
    // change language
    Route::get('/change-language/{locale}', function ($locale) {
        if (!in_array($locale, ['en', 'de'])) {
            abort(400);
        }

        session()->put('locale', $locale);
        \App::setLocale($locale);
        return response()->json(['success', __('Language Updated Success')]);
    });

    ####### Frontend Controller #######
    Route::get('/main-categories', 'FrontendController@partnerCategory');
    Route::get('/service-for', 'FrontendController@getServiceFor');
    Route::get('/search-partners', 'FrontendController@searchPartners');
    Route::get('/getGenders', 'FrontendController@gendersList');
    Route::get('partner/details/{users:username}', 'FrontendController@partnerDetails')->where('slug', '[a-z0-9-]+'); //shop page
    Route::get('partner/details-extra/{users:username}', 'FrontendController@partnerDetailsExtra')->where('slug', '[a-z0-9-]+'); //shop page
    Route::post('request-for-partner', 'FrontendController@requestPartner'); //Request for partner h-adil

});

Route::post('/register', 'Api\AuthController@register');
Route::any('partner/account-verification', 'Api\Partner\PartnerController@partnerVerification')->middleware(['auth:sanctum',]);


Route::get('/partner/paypal/success', 'Api\Partner\PartnerController@successPaypalPlan')->name('partner.paypalSuccess');
Route::get('/partner/paypal/cancel', 'Api\Partner\PartnerController@cencelPaypalPlan')->name('partner.paypalCancel');

Route::prefix('v1')->group(function () {
    Route::post('invoices/', 'LexOfficeApiController@payment_api');
    ##### Auth Route #####fv
    Route::post('/login', 'Api\AuthController@login');
    // Route::post('/register', 'Api\AuthController@register');
    Route::post('/forget-password', 'Api\AuthController@forgetSubmit');
    Route::post('/forget-password/verify-otp', 'Api\AuthController@verifyForgetOtp');
    Route::post('/reset-password-submit', 'Api\AuthController@resetPasswordSubmit');
    Route::post('/push-notification/update', 'Api\UserController@pushNotificationStatus');

    Route::get('/', 'Api\FrontendController@index')->name('home');
    Route::get('profile/{username}', 'Api\FrontendController@profile');
    Route::get('get-user/{user_id}', 'Api\UserController@getUser');
    Route::get('categories/{user_id}', 'Api\FrontendController@getCategory');
    Route::get('subcategories/{parent_id}', 'Api\FrontendController@getSubCategory');
    Route::get('/{slug}', 'Api\FrontendController@getPage')->where('slug', '(terms|about-us|privacy-policy|imprint|faq|agb|partner-agb)');
    Route::get('/settings/{slug}', 'Api\FrontendController@getSettings');

    Route::get('/get-ajax/partner-services', 'Api\FrontendController@getPartnerServicesAjax');
    Route::get('/get-ajax/partner-service-details/{id}', 'Api\FrontendController@getPartnerServicesDetailsAjax');
    Route::post('/like-unlike', 'Api\FrontendController@saveLike')->middleware('auth:sanctum');
    Route::get('/like-list', 'Api\FrontendController@likeList')->middleware('auth:sanctum');
    Route::post('/report/submit', 'Api\FrontendController@reportSubmit')->middleware('auth:sanctum');
    Route::get('/reports', 'Api\FrontendController@allReports')->middleware('auth:sanctum');
    Route::post('/is-favourite-partner', 'Api\FrontendController@isFavouritePartner')->middleware('auth:sanctum');

    Route::get('{user_type}/faqs', 'Api\FrontendController@faqs');
    Route::post('/faq-contact/contact-form-save', 'Api\FrontendController@faq_contact_save');
    Route::get('/services', 'Api\FrontendController@services');
    Route::get('/pages', 'Api\FrontendController@pages');
    Route::get('/legals', 'Api\FrontendController@legals');

    // Guest user Login and Create Booking Api

    Route::post('/login-as-guest', 'Api\GuestUserBookingController@loginAsGuest')->name('login.as.guest');
    Route::post('/verify-guest-otp', 'Api\GuestUserBookingController@verifyGuestOtp')->name('guest_otp_verify');
    Route::post('/resend-guest-otp', 'Api\GuestUserBookingController@resendGuestOtp')->name('guest_otp_resend');

    Route::get('/checkout/availability', 'Api\CartController@checkAvailability');

    Route::get('guest-cart/{id?}', 'Api\GuestUserBookingController@cart_view')->name('cart');
    Route::get('guest-cart/clear/{id?}', 'Api\GuestUserBookingController@clearCart');
    Route::post('/guest-cart/save', 'Api\GuestUserBookingController@saveCartItem');
    Route::post('/guest-cart/updateQuantity', 'Api\GuestUserBookingController@updateCartQuantity');
    Route::post('guest-checkout/save', 'Api\CheckoutController@guestCheckoutSend');
    ####### Protected Route #######
    Route::middleware('auth:sanctum')->group(function () {
        //auth
        Route::get('/user', 'Api\AuthController@loginUser');
        Route::post('/logout', 'Api\AuthController@logout');
        Route::post('/partner/is-online-payment-active', 'Api\AuthController@isOnlinePaymentActive');
        ####### Cart Controller ######
        Route::post('/get-notifications', 'Api\CommonController@all_notifications');
        Route::get('cart', 'Api\CartController@cart_view')->name('cart');
        Route::get('cart/clear', 'Api\CartController@clearCart');
        Route::post('/cart/save', 'Api\CartController@saveCartItem');
//        Route::get('/checkout/availability', 'Api\CartController@checkAvailability');
        Route::post('/cart/updateQuantity', 'Api\CartController@updateCartQuantity');
    });

    ######## Customer Route Start #########
    Route::middleware(['auth:sanctum', 'verified', 'role:customer'])->group(function () {

        ##* Checkout Controller *##
        Route::post('coupon-check', 'Api\CheckoutController@checkCoupon')->name('checkCoupon');
        Route::get('checkout', 'Api\CheckoutController@checkout')->name('checkout');
        Route::post('checkout/send', 'Api\CheckoutController@send');
        Route::get('booking/payment/success', 'Api\CheckoutController@paymentSuccess');
        Route::get('booking/payment/cancel', 'Api\CheckoutController@cancelPaypal');
        Route::get('/payment/paypal/success', 'Api\CheckoutController@successPaypal')->name('paypalSuccess');
        Route::get('/payment/paypal/cancel', 'Api\CheckoutController@cancelPaypal')->name('paypalCancel');

        #####* User Controller *#####
        Route::get('customer/dashboard', 'Api\UserController@userDashboard')->name('user.dashboard');
        Route::post('customer/get-booking-by-date', 'Api\UserController@getBookingByDate')->name('partner.getBookingByDate');
        Route::post('/account-deactivate', 'Api\UserController@accountDeactive');

        Route::get('customer/get-partner-subscription/{id}', 'Api\UserController@getPartnerSubscription');

        #####* Booking Controller *#####
        Route::get('customer/bookings/{type}', 'Api\BookingController@allBooking')->name('customer.all-booking');
        Route::get('customer/booking/{booking_id}', 'Api\BookingController@bookingDetails')->name('customer.booking-details');
        Route::get('customer/booking/invoice/{booking_id}', 'Api\BookingController@printInvoice')->name('customer.printInvoice');
        Route::post('customer/booking/update-status', 'Api\BookingController@updateStatus')->name('customer.updateStatus');
        Route::post('customer/send-feedback', 'Api\BookingController@sendFeedback');
        Route::post('customer/booking/Reschedule', 'Api\BookingController@bookingReschedule');

        ########## Customer Profile #############

        Route::post('customer/account-settings/save', 'Api\Customer\SettingController@updateProfile')->name('customer.profile.update');
        Route::post('customer/change-password', 'Api\Customer\SettingController@changePassword')->name('customer.change-password');
        Route::any('customer/account-delete', 'Api\Customer\SettingController@deleteAccount')->name('customer.account-delete');

        Route::post('customer/change-email-request', 'Api\Customer\SettingController@changeEmailReq')->name('customer.change-email-request');
        Route::post('customer/verify-email-otp', 'Api\Customer\SettingController@verifyEmailOtp')->name('customer.verify-email-otp');

        ####### transactions ########

        Route::get('customer/get-ajax/transactions', 'Api\Customer\TransactionController@getAjaxTransaction');

        //nearby salon
        Route::get('customer/nearby-salons', 'Api\Customer\NearbySalonController@getNearbySalon');
        //level
        Route::get('customer/level', 'Api\UserController@getLevel');
        ###*** Notification Controller  **####

        Route::get('/notifications', '\App\Http\Controllers\APi\Partner\NotificationController@notifications');

        Route::get('/notifications/mark-as-read/{id}', '\App\Http\Controllers\APi\Partner\NotificationController@markAsRead');

    });
    //################# Customer Route end
    Route::get('test', function() {
        return response()->json(['message' => 'API is working']);
    });
    ######## These routes no need partner verification #########
    
    // Route::any('partner/account-verification', 'Api\Partner\PartnerController@partnerVerification')->middleware(['auth:sanctum',]);

    Route::any('customer/account-verification', 'Api\UserController@customerVerification')->middleware(['auth:sanctum',]);

    Route::post('account-settings/image-upload', 'Api\CommonController@ajaxImageUpload')->middleware(['auth:sanctum',]);

    ##########** verified partner also can access **###########
    Route::middleware(['auth:sanctum', 'role:partner'])->namespace('Api\Partner')->prefix('partner')->group(function () {

        #** Dashboard Controller **#
        Route::get('/dashboard', 'DashboardController@dashboard')->name('partner.dashboard');
        Route::post('/get-booking-by-date', 'DashboardController@getBookingByDate')->name('partner.getBookingByDate');

        Route::get('/plans', 'PartnerController@getPlans');
        Route::post('/cancel-active-plan', 'PartnerController@partner_manual_plan_cancellation');
        Route::post('/plan-payment', 'PartnerController@planPayment');

        #** Partner Controller **#
        Route::get('/account-settings', 'PartnerController@settingsPage')->name('partner.account-settings');
        Route::post('/settings/update', 'PartnerController@settingsUpdate');
        Route::post('/account-deactivate', 'PartnerController@accountDeactive');
        Route::any('/account-delete', 'PartnerController@deleteAccount');

        Route::post('/change-password', 'PartnerController@changePassword')->name('partner.change-password');
        Route::get('/publish-shop', 'PartnerController@publishShop');

        Route::post('/change-email-request', 'PartnerController@changeEmailReq');
        Route::post('/verify-email-otp', 'PartnerController@verifyEmailOtp');

        #** Product Controller **#
        Route::get('/services', 'ProductController@index');
        Route::post('/service/save', 'ProductController@save');
        Route::get('/service/get/{id}', 'ProductController@getProduct');
        Route::get('/service/delete/{id}', 'ProductController@delete');

        #** Portfolio Controller **#
        Route::get('/portfolio', 'PortfolioController@index');
        Route::post('/portfolio/save', 'PortfolioController@save');
        Route::get('/portfolio/get/{id}', 'PortfolioController@getPortfolio');
        Route::get('/portfolio/delete/{id}', 'PortfolioController@delete');
        Route::post('/portfolio/update-order', 'PortfolioController@updatePortfolioOrder');
        #** Employee Controller **#
        Route::get('/employees', 'EmployeeController@index');
        Route::post('/employee/save', 'EmployeeController@save');
        Route::get('/employee/get/{id}', 'EmployeeController@getEmployee');
        Route::get('/employee/delete/{id}', 'EmployeeController@delete');

        ##** Category Controller **###
        Route::get('/categories', 'CategoryController@index')->name('partner.categories');
        Route::post('/categories/save', 'CategoryController@save')->name('partner.category.save');
        Route::get('/categories/get/{id}', 'CategoryController@getCategory')->name('partner.category.get');
        Route::get('/categories/delete/{id}', 'CategoryController@delete')->name('partner.category.delete');

        Route::get('/categories/set-order/{id?}', 'CategoryController@setCategoryOrder')->name('partner.setCategoryOrder');
        Route::post('/categories/update-order', 'CategoryController@updateCategoryOrder')->name('partner.updateCategoryOrder');

        Route::get('/parent-categories', 'CategoryController@parentCategories')->name('partner.parentCategories');
        Route::get('/sub-categories/{parent_cat_id}', 'CategoryController@subCategories')->name('partner.subCategories');

//        Route::post('/delete_category', 'CategoryController@delete')->name('partner.category.save');

        ####### All Booking ########
        Route::get('/bookings/{status}', 'PartnerBookingController@allPartnerBooking')->name('partner.all-booking');
        Route::get('booking/{booking_id}', 'PartnerBookingController@bookingDetails')->name('partner.booking-details');
        Route::post('booking/assign-employee', 'PartnerBookingController@assignEmployee')->name('partner.assign-employee');
        Route::post('booking/update-status', 'PartnerBookingController@updateStatus')->name('partner.updateStatuse');
        Route::get('booking/invoice/{booking_id}', 'PartnerBookingController@printInvoice')->name('partner.printInvoice');
        Route::post('send-feedback', 'PartnerBookingController@sendFeedback');
        Route::post('booking/Reschedule', 'PartnerBookingController@bookingReschedule');
        Route::post('extra-distance-km', 'PartnerBookingController@extraKMDistance');
        ####### Earnings Controller ########
        Route::get('/earnings', 'EarningController@earnings')->name('partner.earnings');
        Route::get('/get-ajax/transactions', 'EarningController@getAjaxTransaction');

        ###*** Withdrawal Controller  **####
        Route::get('/payment-methods', 'WithdrawalController@showPaymentMethodsPage');
        Route::get('withdrawal/get-method/{id}', 'WithdrawalController@getSingleMethod');
        Route::delete('withdrawal/payment-method/delete/{id}', 'WithdrawalController@delete');
        Route::put('withdrawal/payment-method/make-primary', 'WithdrawalController@makePrimary');
        Route::post('/withdrawal/add-bank/save', 'WithdrawalController@saveBank');
        Route::post('/withdrawal/request/send', 'WithdrawalController@withdrawRequestSend');

        ###*** Notification Controller  **####

        Route::post('create-appointment/confirm', 'PartnerBookingController@CreatePosBooking');

        Route::get('/notifications/mark-as-read/{id}', 'NotificationController@markAsRead');
        Route::get('/notifications', 'NotificationController@notifications');

        Route::get('/stripe-connect', 'StripeController@stripeConnect');
        Route::get('/level', 'PartnerController@getLevel');

        #* Schedule Controller **#
        Route::get('/schedule-settings', 'ScheduleController@index');
        Route::post('/schedule-settings/save', 'ScheduleController@save')->name('partner.schedule-save');
        Route::get('/get-off-days/{id?}', 'ScheduleController@get_off_days');
        Route::get('/get-off-days-with-booking/{id?}', 'ScheduleController@get_off_days_with_booking');
        Route::get('/get-off-time-by-date', 'ScheduleController@get_off_time_by_date');
        Route::post('/off-day-time', 'ScheduleController@off_day_time');
        Route::post('/off-multiple-days', 'ScheduleController@off_multiple_days');

    });
    ####### Partner Routes End ##########

    ######## Employee Routes Start #########
    Route::middleware(['auth:sanctum', 'verified', 'role:employee'])->namespace('Api\Employee')->prefix('employee')->group(function () {

        ##* Dashboard Controller *##
        Route::get('/dashboard', 'DashboardController@dashboard')->name('employee.dashboard');
        Route::post('/get-booking-by-date', 'DashboardController@getBookingByDate')->name('partner.getBookingByDate');
        ##* Employee Controller *##

        Route::post('account-settings/save', 'EmployeeController@updateProfile')->name('employee.profile.update');
        Route::post('change-password', 'EmployeeController@changePassword')->name('employee.change-password');
        Route::post('/account-deactivate', 'EmployeeController@accountDeactive');
        Route::post('create-appointment/confirm', 'EmployeeController@CreateCustomBooking');
        ####### Employee All Booking ########
        Route::get('/bookings/{status}', 'BookingController@allPartnerBooking')->name('employee.all-booking');
        Route::get('booking/{booking_id}', 'BookingController@bookingDetails')->name('employee.booking-details');
        Route::post('booking/assign-employee', 'BookingController@assignEmployee')->name('employee.assign-employee');
        Route::post('booking/update-status', 'BookingController@updateStatus')->name('employee.updateStatuse');
        Route::get('booking/invoice/{booking_id}', 'BookingController@printInvoice')->name('employee.printInvoice');
        Route::post('booking/Reschedule', 'BookingController@bookingReschedule');
        Route::post('send-feedback', 'BookingController@sendFeedback');

        ###*** Notification Controller  **####

        Route::get('/notifications', '\App\Http\Controllers\APi\Partner\NotificationController@notifications');
        Route::get('/notifications/mark-as-read/{id}', '\App\Http\Controllers\APi\Partner\NotificationController@markAsRead');

        #* Employee Schedule Controller **#
        Route::get('/schedule-settings', 'EmployeeScheduleController@index');
        Route::post('/schedule-settings/save', 'EmployeeScheduleController@save')->name('partner.schedule-save');
        Route::get('/get-off-days', 'EmployeeScheduleController@get_off_days');
        Route::get('/get-off-days-with-booking', 'EmployeeScheduleController@get_off_days_with_booking');
        Route::get('/get-off-time-by-date', 'EmployeeScheduleController@get_off_time_by_date');
        Route::post('/off-day-time', 'EmployeeScheduleController@off_day_time');
        Route::post('/off-multiple-days', 'EmployeeScheduleController@off_multiple_days');


    });
    ####### Employee Routes End ##########

    ########### Newsletter #############
    Route::post('newsletter', 'NewsletterController@subscriber');

});

