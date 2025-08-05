<?php

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\ExcelImportController;
    use App\Http\Controllers\InstagramController;
use App\Http\Controllers\Partner\EmployeeController;
use App\Http\Controllers\Partner\PartnerBookingController;



//################ IMPORTANT !!!!!!!!!!!!!!!!!
// cron job . set this cron job for every minutes in cpanel
Route::get('/run-artisan', function () {
    //get the user which one delete before 3 days
    \Artisan::call('schedule:run');
    \Artisan::call('queue:work');
    return "Queue Success";
});

Route::get('auth/{service_name}', [SocialAuthController::class, 'redirectTo'])->name('google.login');
Route::get('auth/{service_name}/callback', [SocialAuthController::class, 'handleCallback']);


//############# IMPORTANT !!!!!!!!!!!!!!!!!

//clear cache route
Route::get('/cache-clear', function () {

    // \Artisan::call('config:cache');
    \Artisan::call('cache:clear');
    // \Artisan::call('queue:clear');
    \Artisan::call('view:clear');
    \Artisan::call('config:cache');
    return back()->with('success', 'Cache Cleared Successfully!');
});

Route::get('migrate', function () {
    Artisan::call('migrate');
    return "Migrate is completed";
});

// change language
// Route::get('/change-language/{locale}', function ($locale) {

//     if (!in_array($locale, ['en', 'de'])) {
//         abort(400);
//     }

//     // session()->put('locale', $locale);
//     // \App::setLocale($locale);
//     session()->put('locale', 'de');
//     \App::setLocale('de');
//     return back()->with('success', __('Language Updated Success'));
// });
Route::get('/change-language/{locale}', function ($locale) {
    $supported = ['de', 'de-DE', 'de-AT', 'de-CH', 'nl-NL', 'fr-CH'];

    if (!in_array($locale, $supported)) {
        abort(400, 'Unsupported locale');
    }

    session()->put('locale', $locale);
    \App::setLocale($locale);

    return back()->with('success', __('Language Updated Success'));
});

//stripe connect webhook
Route::stripeWebhooks('stripe-webhook/connect');


//Google Calendar Api's

Route::get('oauth', 'CartController@oauth')->name('oauthCallback');
// import unregistered partners
Route::get('/import-un-registerd-partners', 'SeoNonRegisterPartnersController@index')->name('import.non_partners');
Route::post('/import-un-registerd-partners', 'SeoNonRegisterPartnersController@import')->name('import.un_registerd_partners');

// import Seo Data
Route::get('/import-seoData', 'ExcelImportController@index');
Route::post('/import-seoData', 'ExcelImportController@import')->name('import.excel');


Route::post('request-for-partner', 'FrontendController@request_for_partner')->name('request_for_partner');
Route::post('request-for-seo-data', 'FrontendController@request_for_seo_data')->name('request_for_seo_data');

//auth controller start
Route::get('/register', 'AuthController@registerFormShow');
Route::get('{locale}/register', 'AuthController@registerFormShow');
Route::get('partner', 'FrontendController@partnerPage');
Route::get('partner/register', 'AuthController@partnerRegisterFormShow');
Route::get('{locale}/partner/register', 'AuthController@partnerRegisterFormShow');
Route::get('partner/thank-you', 'AuthController@partnerRegisterSuccess');
Route::post('/register-submit', 'AuthController@registerSubmit');
// Route::get('/login', 'AuthController@loginFormShow')->name('user.login');

Route::get('auth/{service_name}', 'SocialAuthController@redirectTo');
Route::get('auth/{service_name}/callback', 'SocialAuthController@handleCallback');

Route::get('/verification/notice', 'AuthController@verificationNoticeShow')->name('verification.notice');
Route::post('/login-submit', 'AuthController@loginSubmit');
Route::get('/logout', 'AuthController@logout')->name('user.logout');
Route::get('/verification/email/{token}', 'AuthController@emailVerification');
Route::get('verification/resend', 'AuthController@resendVerification')->middleware('auth');

Route::get('/forget/password', 'AuthController@forgetPasswordPage')->name('user.forget.password');
Route::post('/forget/password/submit', 'AuthController@forgetSubmit');
Route::get('/reset-password/{token}', 'AuthController@resetPasswordPageShow');
Route::post('/reset-password/submit', 'AuthController@resetPasswordSubmit');
//auth controller end
Route::get('{locale}/forget/password', 'AuthController@forgetPasswordPage')->name('user.forget.password');
// Route::post('/cookie-consent', CookieConsentController::class)->name('cookieConsent');
// Route::get('/cookie-consent1', CookieConsentController::class, 'cookieConsent1'])->name('cookieConsent1');

Route::post('/cookie-consent', CookieConsentController::class)->name('cookieConsent'); // uses __invoke()


Route::get('/cookie-consent1', function () {
   Cookie::queue('cookie-consent', 1, 60 * 24 * 365);
        return redirect()->route('home');
})->name('cookieConsent1');

// specific method
//frontend routes
Route::get('verify-captcha', 'CaptchaController@showCaptchaForm')->name('verify.captcha');
Route::post('verify-captcha', 'CaptchaController@verifyCaptcha');



// Route::get('/{slug}', 'FrontendController@getPage')->where('slug', '(terms|about-us|privacy-policy|imprint|faq|agb|partner-agb)');
// Route with optional locale


Route::get('profile/{username}', 'FrontendController@profile');
Route::get('category/get-subcategory/{parent_id}', 'FrontendController@getSubCategory');
Route::get('get/review/ajax', 'FrontendController@getReviewByAjax');
Route::get('/filter-search-data', 'FrontSearchController@filterSearchData');
// Dashboard Tracking Stats
Route::post('/track-visit', 'FrontSearchController@trackVisit')->name('track.visit');
Route::post('/increase-whatsapp-count', 'FrontSearchController@trackWhatsAppCount')->name('increaseWhatsAppCount');
Route::post('/increase-call-count', 'FrontSearchController@trackCallCount')->name('increaseCallCount');

Route::post('/increase-whatsapp-count-non-partner', 'FrontSearchController@trackWhatsAppCountNonPartner')->name('increaseWhatsAppCountNonPartner');
Route::post('/increase-call-count-non-partner', 'FrontSearchController@trackCallCountNonPartner')->name('increaseCallCountNonPartner');


Route::get('saloon/{partners:slug}', function ($slug) {
    return redirect()->route('shop_view', ['partners' => $slug]);
})->where('slug', '[a-z0-9-]+');


Route::post('/get-subcategories-by-parent', 'FrontendController@getSubcategoriesByParent');
Route::get('{locale}/salon-non-partners/{slug}', 'FrontendController@non_register_shop_view')
    ->name('non.register.shop.view');

Route::post('/send-booking-email-nonpartner', 'FrontendController@send_booking_email_nonpartner')->name('send_booking_email_nonpartner');
Route::post('/is_favourite', 'FrontendController@is_favourite')->name('save.is_favourite');
Route::get('/get-ajax/partner-cart-services', 'FrontendController@getPartnerServicesCartAjax');
Route::get('/get-ajax/partner-services', 'FrontendController@getPartnerServicesAjax');
Route::get('/get-ajax/partner-services-profile', 'FrontendController@getPartnerServicesAjaxForProfile');
Route::get('/get-ajax/partner-service-details/{id}', 'FrontendController@getPartnerServicesDetailsAjax');
Route::get('/get-ajax/partner-service-details-profile/{id}', 'FrontendController@getPartnerServicesDetailsAjaxProfile');

Route::post('/faq-contact/contact-form-save', 'FrontendController@faq_contact_save');

Route::get('cart', 'CartController@cart_view')->name('cart');
Route::get('cart/clear', 'CartController@clearCart');
Route::post('/cart/save', 'CartController@saveCartItem');
Route::post('/cart/update_booking', 'CartController@cartUpdateBooking');
Route::get('/checkout/availability', 'CartController@checkAvailability');
Route::get('/checkout/check_booking', 'CartController@checkBooking');
Route::get('/adiltesttingn', 'CartController@adiltesttingn');

Route::get('/login-as-guest', function () {
    return view('auth.login_as_guest');
});

Route::post('/login-as-guest', 'AuthController@loginAsGuest')->name('login.as.guest');

Route::get('guest_checkout', 'CheckoutController@guest_checkout')->name('guest_checkout');

Route::post('guest/checkout/save', 'CheckoutController@guest_send');

Route::get('/verify-guest/{id?}', function () {
    return view('auth.guest_verify_otp');
})->name('guest_verify');

Route::post('/verify-guest-otp', 'AuthController@verifyGuestOtp')->name('guest_otp_verify');

Route::get('/resend-guest-otp/{id}', 'AuthController@resendGuestOtp')->name('guest_otp_resend');

/*
Route::group(['middleware' => 'guest_user'], function () {
    //// Set guest user flag in session
    //session()->put('guest_user', true);
    // Routes accessible to guest users
    Route::get('guest-checkout', 'CheckoutController@guest_checkout')->name('guest_checkout');
    Route::post('checkout/send', 'CheckoutController@send');
});
*/

################# Customer Route Start
Route::middleware(['auth', 'verified', 'role:customer'])->group(function () {
    Route::any('customer/account-verification', 'UserController@customerVerification')->middleware(['auth']);
    Route::post('coupon-check', 'CheckoutController@checkCoupon')->name('checkCoupon');
    Route::get('checkout', 'CheckoutController@checkout')->name('checkout');
    Route::post('checkout/send', 'CheckoutController@send');
    Route::get('booking/payment/success', 'CheckoutController@paymentSuccess');
    Route::get('booking/payment/cancel', 'CheckoutController@cancelPaypal');
    Route::get('/payment/paypal/success', 'CheckoutController@successPaypal')->name('paypalSuccess');
    Route::get('/payment/paypal/cancel', 'CheckoutController@cancelPaypal')->name('paypalCancel');

    Route::get('customer/dashboard', 'UserController@userDashboard')->name('user.dashboard');
    Route::get('customer/bonus', 'UserController@customer_bonus');
    Route::get('customer/get-booking-events', 'UserController@getBookingEvents')->name('customer.getBookingEvents');
    Route::post('customer/account-deactivate', 'UserController@accountDeactive');
    Route::post('customer/account-delete', 'UserController@accountDelete');

    Route::get('customer/bookings/{type}', 'BookingController@allBooking')->name('customer.all-booking');
    Route::get('customer/booking/{booking_id}', 'BookingController@bookingDetails')->name('customer.booking-details');
    Route::get('customer/booking/invoice/{booking_id}', 'BookingController@printInvoice')->name('customer.printInvoice');
    Route::post('customer/booking/update-status', 'BookingController@updateStatus')->name('customer.updateStatus');
    Route::post('customer/send-feedback', 'BookingController@sendFeedback');
    Route::post('customer/booking/Reschedule', 'BookingController@bookingReschedule');

    Route::get('customer/google-calendar-booking', 'BookingController@google_calendar_booking');

    ########## Customer Profile #############
    Route::get('customer/account-settings', 'Customer\SettingController@profileSetting')->name('customer.account-settings');
    Route::post('customer/account-settings/save', 'Customer\SettingController@updateProfile')->name('customer.profile.update');
    Route::post('customer/change-password', 'Customer\SettingController@changePassword')->name('customer.change-password');
    Route::post('customer/change-email-request', 'Customer\SettingController@changeEmailReq')->name('customer.change-email-request');
    Route::get('customer/change-email-view', 'Customer\SettingController@changeEmailview')->name('customer.change-email-view');
    Route::post('customer/verify-email-otp', 'Customer\SettingController@verifyEmailOtp')->name('customer.verify-email-otp');

    Route::get('customer/notifications', 'Partner\NotificationController@index');
    Route::get('customer/notificaiton/mark-as-read/{id}', 'Partner\NotificationController@markAsRead');

    ####### transactions ########
    Route::get('customer/transactions', 'Customer\TransactionController@transactions')->name('customer.transactions');
    Route::get('customer/get-ajax/transactions', 'Customer\TransactionController@getAjaxTransaction');

    //nearby salon
    Route::get('customer/nearby-partners', 'Customer\NearbySalonController@index');
    Route::get('customer/nearby-salon/getByAjax', 'Customer\NearbySalonController@getNearbySalon');

    //level
    Route::get('customer/level', 'Customer\LevelController@index');
    Route::get('customer/like-list', 'Customer\SettingController@likeList');
    // Route::get('customer/add-like/{user_id}', 'Customer\SettingController@add-like')->name('customer/add-like');
});
//################# Customer Route end


//#################these routes no need partner verification
Route::any('partner/account-verification', 'Partner\PartnerController@partnerVerification')->middleware(['auth']);
Route::post('partner/instruction/update', 'Partner\PartnerController@instructionUpdate')->middleware(['auth'])->name("user.instruction.update");

Route::post('account-settings/image-upload', 'CommonController@ajaxImageUpload')->middleware(['auth']);

Route::get('/session-set/{session_type}', 'CommonController@sessionSet');

Route::get('partner/cancel-payment', 'Partner\PartnerController@paymentCancel')->name('cancel.payment');
Route::get('partner/payment-success', 'Partner\PartnerController@paymentSuccess')->name('success.payment');

Route::get('partner/cancel-payment-plans', 'Partner\PartnerController@paymentCancelPlans')->name('cancel.paymentPlans');
Route::get('partner/payment-success-plans', 'Partner\PartnerController@paymentSuccessPlans')->name('success.paymentPlans');
// Route::get(, 'PartnerBookingController@printInvoice')->;
// Route::get('partner/booking/invoice/{booking_id}', [PartnerBookingController::class, 'printInvoice'])->name('partner.printInvoice');
// Route::post('partner/booking/invoice', [PartnerBookingController::class, 'printInvoice'])->name('partner.printInvoice');
//#################verified partner also can access

Route::middleware(['auth', 'role:partner'])->namespace('Partner')->prefix('partner')->group(function () {

Route::get('/facebook/redirect', [InstagramController::class, 'redirectToFacebook']);
Route::get('/facebook/callback', [InstagramController::class, 'handleFacebookCallback']);

    Route::get('/dashboard', 'DashboardController@dashboard')->name('partner.dashboard');
    Route::get('bonus', 'DashboardController@partner_bonus');
    Route::get('/get-booking-events', 'DashboardController@getBookingEvents')->name('partner.getBookingEvents');
    Route::get('/account-settings', 'PartnerController@settingsPage')->name('partner.account-settings');
    Route::post('/settings/update', 'PartnerController@settingsUpdate');
    Route::get('/booking-settings', 'PartnerController@bookingSettingsPage')->name('partner.booking-settings');
    Route::post('/bookingSettings/update', 'PartnerController@bookingSettingsUpdate');
    Route::post('/account-deactivate', 'PartnerController@accountDeactive');
    Route::post('/account-delete', 'PartnerController@accountDelete');
    Route::post('/change-password', 'PartnerController@changePassword')->name('partner.change-password');
    //Change Email Request
    Route::post('/change-email-request', 'PartnerController@changeEmailReq')->name('partner.change-email-request');
    Route::get('/change-email-view', 'PartnerController@changeEmailview')->name('partner.change-email-view');
    Route::post('/verify-email-otp', 'PartnerController@verifyEmailOtp')->name('partner.verify-email-otp');
    //End Change Email Request
    Route::put('update-user-main-category', 'PartnerController@updateUserMainCategory')->name('partner.update-user-main-category');
Route::put('update-user-sub-category', 'PartnerController@updateUserSubCategory')->name('partner.update-user-sub-category');
    Route::get('/publish-shop', 'PartnerController@publishShop');
    Route::get('/plans', 'PartnerController@plans')->name('partner.plans');
    Route::post('/cancel-active-plan', 'PartnerController@partner_manual_plan_cancellation')->name('partner.cancel_active_plan');
    Route::post('/auto-plan-subscriptions', 'PartnerController@partner_auto_subscriptions')->name('partner.auto_subscriptions');
     Route::post('/schedule/update-time', 'PartnerController@updateTime')->name('partner.schedule.update-time');

    //Save Off Days
    Route::post('/off-days', 'DashboardController@save_off_days')->name('partner.off-days');

    Route::get('/plans-planPayment/{id}', 'PartnerController@plan_paymentForm')->name('plans-planPayment');
    Route::post('/plans-paymentsave', 'PartnerController@partnerPaymentSave')->name('partnerPaymentSave');
    Route::post('/plans-partnerDashboardPaymentSave', 'PartnerController@partnerDashboardPaymentSave')->name('partnerDashboardPaymentSave');

    Route::get('/upload-pricelist', 'PartnerController@showPricelistPage');
    Route::post('/upload-pricelist/store', 'PartnerController@storePricelist')->name('partner.pricelist-save');

    Route::get('/services', 'ProductController@index');
    Route::get('/get-subcategories', 'ProductController@getSubcategories')->name('get.subcategories');


    Route::post('/service/save', 'ProductController@save');
    Route::get('/service/get/{id}', 'ProductController@getProduct');
    Route::get('/service/delete/{id}', 'ProductController@delete');

    Route::get('/portfolio', 'PortfolioController@index');
    Route::post('/portfolio/save', 'PortfolioController@save');
    Route::get('/portfolio/get/{id}', 'PortfolioController@getPortfolio');
    Route::get('/portfolio/delete/{id}', 'PortfolioController@delete');
    Route::post('/portfolio/update-order', 'PortfolioController@updatePortfolioOrder')->name('partner.updatePortfolioOrder');

    Route::get('/employees', 'EmployeeController@index');
    Route::post('/employee/save', 'EmployeeController@save');
    Route::get('/employee/get/{id}', 'EmployeeController@getEmployee');
    Route::get('/employee/delete/{id}', 'EmployeeController@delete');

    Route::get('/schedule-settings', 'ScheduleController@index');
    Route::post('/schedule-settings/save', 'ScheduleController@save')->name('partner.schedule-save');
    Route::post('/off-day-time/save', 'ScheduleController@off_day_time')->name('partner.off-time-save');
    Route::get('/get-off-time', 'ScheduleController@get_off_time')->name('partner.get-off-time');

    ############## Category #############
    // Route::get('/categories', 'CategoryController@index')->name('partner.categories');
    Route::post('/categories/save', 'CategoryController@save')->name('partner.category.save');
    Route::get('/categories/get/{id}', 'CategoryController@getCategory')->name('partner.category.get');
    Route::get('/categories/delete/{id}', 'CategoryController@delete')->name('partner.category.delete');

    Route::get('/categories/set-order/{id?}', 'CategoryController@setCategoryOrder')->name('partner.setCategoryOrder');
    Route::post('/categories/update-order', 'CategoryController@updateCategoryOrder')->name('partner.updateCategoryOrder');

    ############## Requested Category #############
    Route::post('/requested-category', 'CategoryController@storeRequestedCategory')->name('requested-category.store');


    ############## New Categories and sub Categories #############

    Route::get('/categories', 'CategoryController@ToShowCategoriesAndSubCategories')->name('partner.categories');
    Route::post('/save-categories', 'CategoryController@saveCategoriesForPartner')->name('save.categories');
    Route::post('/categories/upload', 'CategoryController@uploadImage')->name('categories.upload');

    Route::post('/upload-price-list',  'CategoryController@uploadImage')->name('upload-price-list');

    ############## New Categories and sub Categories for New Settings page #############
    Route::post('/parent-category/store', 'PartnerController@storeParentCategory')->name('parent-category.store');
    Route::post('/sub-category/store', 'PartnerController@storeSubCategory')->name('sub-category.store');
    Route::delete('/delete-super-category/{id}', 'PartnerController@deleteSuperCategory')->name('delete-super-category');
    Route::delete('/delete-sub-category/{id}', 'PartnerController@deleteSubCategory')->name('delete-sub-category');


    ############## AI Generated Categories and Services #############
    Route::get('/AI-categories-Services', 'AIController@index');

    //Save Extra Km
    Route::post('/extra-km-save', 'PartnerBookingController@save_extra_km')->name('partner.save_extra_km');

    ####### All Booking ########
    Route::get('/bookings/{status}', 'PartnerBookingController@allPartnerBooking')->name('partner.all-booking');
    Route::get('booking/{booking_id}', 'PartnerBookingController@bookingDetails')->name('partner.booking-details');
    Route::post('booking/assign-employee', 'PartnerBookingController@assignEmployee')->name('partner.assign-employee');
    Route::post('booking/update-status', 'PartnerBookingController@updateStatus')->name('partner.updateStatuse');
    // comment  by waseem move this rout outside the auth
    Route::get('booking/invoice/{booking_id}', 'PartnerBookingController@printInvoice')->name('partner.printInvoice');
    Route::post('send-feedback', 'PartnerBookingController@sendFeedback');
    Route::post('booking/Reschedule', 'PartnerBookingController@bookingReschedule');
    Route::get('google-calendar-booking', 'PartnerBookingController@google_calendar_booking');

    ####### Earnings ########
    Route::get('/earnings', 'EarningController@earnings')->name('partner.earnings');
    Route::get('/get-ajax/transactions', 'EarningController@getAjaxTransaction');

    Route::get('/payment-methods', 'WithdrawalController@showPaymentMethodsPage');
    Route::get('withdrawal/get-method/{id}', 'WithdrawalController@getSingleMethod');
    Route::delete('withdrawal/payment-method/delete/{id}', 'WithdrawalController@delete');
    Route::put('withdrawal/payment-method/make-primary', 'WithdrawalController@makePrimary');
    Route::post('/withdrawal/add-bank/save', 'WithdrawalController@saveBank');
    Route::post('/withdrawal/request/send', 'WithdrawalController@withdrawRequestSend');

    Route::get('/notifications', 'NotificationController@index');
    Route::get('/notificaiton/mark-as-read/{id}', 'NotificationController@markAsRead');

    //manual booking route
    Route::get('/create-booking', 'PartnerBookingController@showCreateBookingPage');
    Route::get('/get-ajax/services', 'PartnerBookingController@getPartnerServicesAjax');
    Route::post('/pos/confirm', 'PartnerBookingController@CreatePosBooking');

    //stripe connect routes
    Route::get('/stripe-connect', 'StripeController@stripeConnect');
    Route::post('/partner/stripe/connect-without-registration', 'StripeController@stripeConnectWithoutRegistration')->name('stripe.connect');;
    Route::get('/success', function (Request $request) {
        // Handle successful payment, possibly retrieve session details from Stripe
        return view('partner.earnings.index');
    });
    Route::post('/stripe-customer-create', 'StripeController@createSCustomer')->name('stripe_customer_create');
    //Route::post('/stripe-charge-payment', 'StripeController@createChargeStripe')->name('stripe_charge_payment');

    Route::get('/secret_login_partner/{id}', 'EmployeeController@secretLoginPartner');

    Route::get('/getEmployeeCalendar/{id}', 'EmployeeController@getEmployeeCalendar')->name('get_employee_calendar');
    Route::get('/get_booking_events_all/{id}', 'EmployeeController@getBookingEventsAll')->name('partner.getBookingEventsAll');

    Route::get('/import-service', 'ServiceImportController@index');
    Route::post('/import-service', 'ServiceImportController@import')->name('partner.import_service');
});

//#################message routes
Route::get('/inbox', 'MessageController@index');

//Route::post('/off-day-time-employee/save', 'ScheduleController@off_day_time')->name('employee.off-time-save');
//Route::get('/get-off-time-employee', 'ScheduleController@get_off_time')->name('employee.get-off-time');

//################# Employee Routes Start
Route::middleware(['auth', 'verified', 'role:employee'])->namespace('Employee')->prefix('employee')->group(function () {

    Route::get('/dashboard', 'DashboardController@dashboard')->name('employee.dashboard');
    Route::get('/get-booking-events', 'DashboardController@getBookingEvents')->name('employee.getBookingEvents');

    Route::get('account-settings', 'EmployeeController@profileSetting')->name('employee.profile');
    Route::post('account-settings/save', 'EmployeeController@updateProfile')->name('employee.profile.update');
    Route::post('change-password', 'EmployeeController@changePassword')->name('employee.change-password');
    Route::post('/account-deactivate', 'EmployeeController@accountDeactive');

    //manual booking route  // customer-create-booking
    Route::get('/create-booking', 'EmployeeBookingController@showCreateBookingPage');
    Route::get('/get-ajax/services', 'EmployeeBookingController@getPartnerServicesAjax');
    Route::post('/pos/confirm', 'EmployeeBookingController@CreatePosBooking');

    ####### All Booking ########
    Route::get('/bookings/{status}', 'BookingController@allPartnerBooking')->name('employee.all-booking');
    Route::get('booking/{booking_id}', 'BookingController@bookingDetails')->name('employee.booking-details');
    Route::post('booking/assign-employee', 'BookingController@assignEmployee')->name('employee.assign-employee');
    Route::post('booking/update-status', 'BookingController@updateStatus')->name('employee.updateStatuse');
    Route::get('booking/invoice/{booking_id}', 'BookingController@printInvoice')->name('employee.printInvoice');
    Route::post('booking/Reschedule', 'BookingController@bookingReschedule');
    Route::post('send-feedback', 'BookingController@sendFeedback');

    Route::get('/notifications', '\App\Http\Controllers\Partner\NotificationController@index');
    Route::get('/notificaiton/mark-as-read/{id}', '\App\Http\Controllers\Partner\NotificationController@markAsRead');

    //Save Off Days
    Route::post('/off-days-employee', 'DashboardController@save_off_days')->name('employee.off-days');
    Route::post('/off-day-time-employee/save', 'ScheduleController@off_day_time')->name('employee.off-time-save');
    Route::get('/get-off-time-employee', 'ScheduleController@get_off_time')->name('employee.get-off-time');

    Route::get('/back_to_partner_account', 'EmployeeController@backToPartnerAccount')->name('back_to_partner_account');
});

//################# Employee Routes End
Route::get('/sitemap.xml', '\App\Http\Controllers\SitemapController@index');
Route::get('/sitemap-for-cities.xml', '\App\Http\Controllers\SitemapControllerCities@index');

Route::get('/local/download-sitemap', '\App\Http\Controllers\SitemapController@download');

########### Feedback #############
Route::middleware('auth')->group(function () {
    Route::get('feedback', 'User\FeedbackController@index')->name('feedback');
    Route::post('feedback/save', 'User\FeedbackController@save')->name('feedback.save');
});

########### Newsletter #############
Route::post('newsletter', 'NewsletterController@subscriber');

//notification routeuse

// Farhan Commented this Notification Controllers

Route::patch('/fcm-token', '\App\Http\Controllers\NotificationController@updateToken')->name('fcmToken');

Route::get('/searchtwo', 'FrontSearchController@searchTwo');


Route::get('{locale}/{cat_slug}/{city}/mobiler-friseur/{categoryname?}/{cityname?}/{latitude?}/{longitude?}', 'FrontSearchController@fromHomeBookNow');

Route::get('/favicon.ico', function () {
    abort(404);
});Route::get('/favicon.ico', function () {
    abort(404);
});
Route::get('bootstrap.min.js.map', function () {
    abort(404);
});
Route::get('/.well-known/{any?}', function () {
    abort(404);
})->where('any', '.*');
Route::get('/robots.txt', function () {
    abort(404);
});
Route::get('/manifest.json', function () {
    abort(404);
});

Route::get('{locale}/salon/{partners:slug}', 'FrontendController@shop_view')->where('slug', '[a-z0-9-]+')->name('shop_view');

    Route::any('{locale}/{cat_slug}/{city}', 'FrontSearchController@partner_search_new')
        ->name('localized.search');

         Route::get('{locale}/{cat_slug}/{city}/mobiler-friseur/{categoryname?}/{cityname?}/{latitude?}/{longitude?}', 'FrontSearchController@fromHomeBookNow');



Route::get('/change-language/{locale}', function ($locale) {

        session(['locale' => $locale]);

     return redirect()->route('home.redirect', ['locale' => $locale]);
});


Route::get('/instagram/login', [InstagramController::class, 'redirectToFacebook'])->name('instagram.login');
Route::get('/auth/instagram/callback', [InstagramController::class, 'handleFacebookCallback'])->name('instagram.callback');
Route::get('/instagram/import', [InstagramController::class, 'import'])->name('instagram.import');
Route::get('/instagram/fetch', [InstagramController::class, 'fetch'])->name('instagram.fetch');
// Route::any('/{partner_categories:cat_slug}/{city?}', 'FrontSearchController@partner_search_new')->name('partner_search');

Route::fallback(function () {
    return response()->view('page_not_found', [], 404);
});



function mapCountryToLocale($country)
{
    switch ($country) {
        case 'de': return 'de-DE';
        case 'at': return 'de-AT';
        case 'ch': return 'de-CH';
        case 'nl': return 'nl-NL';
        case 'fr': return 'fr-CH';
        case 'en': return 'en';
        default:   return 'de-DE';
    }
}

$slugsToRedirect = [
    'imprint', 'about-us', 'privacy-policy', 'terms', 'faq', 'agb', 'partner-agb',
];

$extraSlugRoutes = [
    'faq-contact' => 'faq_contact',
    'partner-faq-contact' => 'partner_faq_contact',
    'customer-faq-contact' => 'customer_faq_contact',
];

// Redirects
foreach ($slugsToRedirect as $slug) {
    Route::get($slug, function () use ($slug) {
        $shortLocale = substr(Session::get('locale', config('app.locale', 'de')), 0, 2);
        $locale = mapCountryToLocale($shortLocale);
        return redirect("/{$locale}/{$slug}");
    });
}

foreach ($extraSlugRoutes as $slug => $controllerMethod) {
    Route::get($slug, function () use ($slug) {

        $shortLocale = substr(Session::get('locale', config('app.locale', 'de')), 0, 2);
        $locale = mapCountryToLocale($shortLocale);
        return redirect("/{$locale}/{$slug}");
    });
}

// Localized Pages
Route::get('{locale}/{slug}', 'FrontendController@getPage')
    ->where([
        'locale' => '[a-z]{2}(?:-[A-Z]{2})?',
        'slug' => implode('|', $slugsToRedirect),
    ])
    ->name('page');

// Localized Controller Routes
foreach ($extraSlugRoutes as $slug => $controllerMethod) {
    Route::get('{locale}/' . $slug, [FrontendController::class, $controllerMethod])
        ->where(['locale' => '[a-z]{2}(?:-[A-Z]{2})?']);
}

// Home & root redirect
Route::get('{locale}/', [FrontendController::class, 'index'])
    ->where(['locale' => '[a-z]{2}(?:-[A-Z]{2})?'])
    ->name('home');

Route::get('/', function () {
    $shortLocale = substr(Session::get('locale', config('app.locale', 'de')), 0, 2);
    $locale = mapCountryToLocale($shortLocale);
    return redirect("/{$locale}/");
})->name('home.redirect');


   Route::get('/login', function () {
    $shortLocale = substr(session('locale', config('app.locale', 'de')), 0, 2);
    $locale = mapCountryToLocale($shortLocale); // Make sure this function exists

    return redirect("/{$locale}/login");
});

Route::get('{locale?}/login', 'AuthController@loginFormShow')
    ->where(['locale' => '[a-z]{2}(?:-[A-Z]{2})?'])
    ->name('user.login');



// Route::get('/faq-contact', 'FrontendController@faq_contact');
// Route::get('/partner-faq-contact', 'FrontendController@partner_faq_contact');
// Route::get('/customer-faq-contact', 'FrontendController@customer_faq_contact');


// function mapCountryToLocale($country)
// {
//     switch ($country) {
//          case 'de': return 'de-DE';
//          case 'at': return 'de-AT';
//          case 'ch': return 'de-CH';
//          case 'nl': return 'nl-NL';
//          case 'fr': return 'fr-CH';
//          case 'en': return 'en';
//         default:   return 'de-DE';
//     }
// }

// // List of slugs to apply locale-based redirection for
// $slugsToRedirect = [
//     'imprint',
//     'about-us',
//     'privacy-policy',
//     'terms',
//     'faq',
//     'agb',
//     'partner-agb',
// ];

// // Register redirect routes for those slugs
// foreach ($slugsToRedirect as $slug) {
//     Route::get($slug, function () use ($slug) {
//         // You could get this from session, browser, IP, etc.
//         $shortLocale = substr(config('app.locale', 'de-DE'), 0, 2);
//         $locale = mapCountryToLocale($shortLocale);

//         return redirect("/{$locale}/{$slug}");
//     });
// }

// // Localized route handling (after redirect)
// Route::get('{locale}/{slug}', 'FrontendController@getPage')
//     ->where([
//         'locale' => '[a-z]{2}(?:-[A-Z]{2})?', // e.g., de-DE, nl-NL
//         'slug' => implode('|', $slugsToRedirect), // use same list for safety
//     ])
//     ->name('page');

//     Route::get('{locale}/', [FrontendController::class, 'index'])
//     ->where(['locale' => '[a-z]{2}(?:-[A-Z]{2})?'])
//     ->name('home');

//     Route::get('/', function () {
//     $shortLocale = substr(config('app.locale', 'de'), 0, 2);
//     $locale = mapCountryToLocale($shortLocale);

//     return redirect("/{$locale}/");
// });

// Route::get('salon-non-partners/{seo_non_register_partners:slug}', 'FrontendController@non_register_shop_view')->where('slug', '[a-z0-9-]+')->name('non_register_shop_view');
