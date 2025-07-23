<?php

use App\Http\Controllers\Admin\PlanController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use App\Http\Controller\Admin\AuthenticationController;
use App\Http\Controller\Admin\PartnerPlanController;
/*
|--------------------------------------------------------------------------
| Amin Routes
|--------------------------------------------------------------------------
|
| here have all admin routes
|
*/


Route::withoutMiddleware([])->group(function () {
    Route::get('/login', 'AuthenticationController@login')->name('admin.login');
    Route::post('/login/submit', 'AuthenticationController@loginSubmit')->name('admin.login-submit');

    //forget password
    Route::get('/forget-password', 'AuthenticationController@forgetPassword');
    Route::post('/forget/password/submit','AuthenticationController@forgetSubmit');
    Route::get('/reset-password/{token}','AuthenticationController@resetPasswordPageShow');
    Route::post('/reset-password/submit','AuthenticationController@resetPasswordSubmit');

    Route::get('/logout', 'AuthenticationController@logout');
});

Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard', 'DashboardController@dashboard')->name('admin.dashboard');

    ############## Profile ##############
    Route::get('/profile', 'ProfileSettingsController@index')->name('admin.profile');
    Route::post('/profile/update', 'ProfileSettingsController@settingsUpdate')->name('admin.profile.update');
    Route::post('/profile/change-password', 'ProfileSettingsController@changePassword')->name('admin.change_password');

    ############## Email templates ##############
    Route::get('/email-templates', 'EmailController@index')->name('admin.email.template');
    Route::get('/email-template/{id}', 'EmailController@edit');
    Route::post('/email-template/update', 'EmailController@emailTemplateUpdate');

    ############# Customer ##############
    Route::get('/users/customers', 'UserController@allCustomer')->name('admin.users.customers');
    Route::get('/users/delete-customer/{id}', 'UserController@deleteCustomer')->name('admin.customer.delete');
    Route::get('/users/customer/details/{id}', 'UserController@customerDetails')->name('admin.customer.details');
    //secret login
    Route::get('/users/restore/{id}', 'UserController@restoreAccount');
    Route::get('/user/secret_login/{id}', 'UserController@secretLogin');

    ############# Partner #############
    Route::get('/users/partners', 'UserController@allPartner')->name('admin.users.partners');
    Route::get('/users/new_partners', 'UserController@newPartner')->name('admin.users.newpartners');
    Route::get('/users/update_new_partners', 'UserController@updateNewPartners')->name('admin.users.updatenewpartners');
    Route::get('/users/delete-partner/{id}', 'UserController@deletePartner')->name('admin.partner.delete');
    Route::any('/users/delete-multi-partners', 'UserController@multiDeletePartners')->name('admin.partner.multi_delete');

    Route::get('/users/partner/details/{id}', 'UserController@partnerDetails')->name('admin.partner.details');
    Route::post('/users/status/is_verified_partner/', 'UserController@partnerVerification')->name('admin.partner.verification');
    Route::post('/users/status/isPublished', 'UserController@isPublished')->name('admin.partner.isPublished');
    Route::post('/users/savenote', 'UserController@saveNote')->name('admin.partner.saveNote');
    Route::post('/users/edit_user', 'UserController@editUser')->name('admin.partner.editUser');

    ############# Employee #############
    Route::get('/users/employee', 'UserController@allEmployee')->name('admin.users.employee');
    Route::get('/users/delete-employee/{id}', 'UserController@deletePartner')->name('admin.employee.delete');

    ############## Chnage status #############
    Route::get('/users/change-status/{id}', 'UserController@changeStatus')->name('admin.changeStatus');


    ############## Category #############
    Route::get('/categories', 'CategoryController@index')->name('admin.categories');
    Route::post('/categories/save', 'CategoryController@save')->name('admin.category.save');
    Route::get('/categories/get/{id}', 'CategoryController@getCategory')->name('admin.category.get');
    Route::get('/categories/delete/{id}', 'CategoryController@delete')->name('admin.category.delete');

    ############## CRUD FOR Category and sub category #############

    Route::get('/categories&subcategories', 'CategoryController@showCategoriesAndSubCategories')->name('showCategoriesAndSubCategories');
    Route::get('/CreateCategoriesAndSubCategories', 'CategoryController@createCategoriesAndSubCategories')->name('createCategoriesAndSubCategories');
    Route::post('/StoreCategoriesAndSubCategories', 'CategoryController@storeCategoriesAndSubCategories')->name('storeCategoriesAndSubCategories');
    Route::get('/EditCategoriesAndSubCategories/{id}', 'CategoryController@editCategoriesAndSubCategories')->name('editCategoriesAndSubCategories');
    Route::put('/UpdateCategoriesAndSubCategories/{id}', 'CategoryController@updateCategoriesAndSubCategories')->name('updateCategoriesAndSubCategories');
    Route::delete('/DeleteCategoriesAndSubCategories/{id}', 'CategoryController@deleteCategoriesAndSubCategories')->name('deleteCategoriesAndSubCategories');

     ############## Requested Category and sub category #############
     Route::get('/Requested-categories&subcategories', 'CategoryController@showRequestedCategories_subCat')->name('showRequestedCategories_subCat');
     Route::get('ApproveCategory/{id}', 'CategoryController@approveCategory')->name('approveCategory');
     Route::delete('/Delete/Requested-CategoriesAndSubCategories/{id}', 'CategoryController@deleteRequestedCategoriesAndSubCategories')->name('deleteRequestedCategoriesAndSubCategories');

    ############## Admin Plan #############
    Route::get('/plans', 'PlanController@index')->name('admin.plans');
    Route::post('/plans/save', 'PlanController@save')->name('admin.plan.save');
    Route::get('/plans/get/{id}', 'PlanController@getPlan')->name('admin.plan.get');
    Route::get('/plans/delete/{id}', 'PlanController@delete')->name('admin.plan.delete');

    ############## Admin Partner Plans #############
    Route::get('/partner_plans/{id?}', 'PartnerPlanController@index')->name('admin.partner_plan');
    Route::post('/partner_plans/save', 'PartnerPlanController@save')->name('admin.partner_plan.save');
    Route::get('/partner_plans/get/{id}', 'PartnerPlanController@getPlan')->name('admin.partner_plan.get');
    Route::get('/partner_plans/delete/{id}', 'PartnerPlanController@delete')->name('admin.partner_plan.delete');

    ############## Service Types #############
    Route::get('/service-types', 'ServiceTypesController@index')->name('admin.service-types');
    Route::post('/service-types/save', 'ServiceTypesController@save')->name('admin.service-types.save');
    Route::get('/service-types/get/{id}', 'ServiceTypesController@getServiceType')->name('admin.service-types.get');
    Route::get('/service-types/delete/{id}', 'ServiceTypesController@delete')->name('admin.service-types.delete');


    ############## Settings #############
    Route::get('/all-settings/{type}', 'SettingsController@getSetting')->name('admin.settings.type');
    Route::post('/save-settings', 'SettingsController@saveSetting')->name('admin.settings.save');

    ######## Products/Services ########
    Route::get('/all-products', 'ProductController@index')->name('admin.products');
    Route::post('/product/save', 'ProductController@save')->name('admin.product.save');
    Route::get('/product/get/{id}', 'ProductController@getProduct')->name('admin.product.get');
    Route::get('/product/delete/{id}', 'ProductController@delete')->name('admin.product.delete');

    ######## Payment Gateway ########
    Route::get('/payment-gateway', 'PaymentGatewayController@index')->name('admin.payment-gateway');
    Route::get('/payment-gateway/get/{id}', 'PaymentGatewayController@getGateway')->name('admin.payment-gateway.get');
    Route::post('/payment-gateway/save', 'PaymentGatewayController@save')->name('admin.payment-gateway.save');
    Route::get('/payment-gateway/delete/{id}', 'PaymentGatewayController@delete')->name('admin.payment-gateway.delete');

    ######## Pages ########
    Route::get('/all-pages', 'PageController@index')->name('admin.pages');
    Route::get('/pages/create-page', 'PageController@create')->name('admin.page.create');
    Route::get('/pages/edit-page/{id}', 'PageController@edit')->name('admin.page.edit');
    Route::post('/pages/update', 'PageController@updatePage')->name('admin.page.update');
    Route::get('/pages/delete/{id}', 'PageController@delete')->name('admin.page.delete');

    ######## FAQ ########
    Route::get('/all-faqs', 'FAQController@index')->name('admin.faq');
    Route::get('/faqs/get-faq/{id}', 'FAQController@getFaq')->name('admin.faq.get');
    Route::post('/faqs/save', 'FAQController@save')->name('admin.faq.save');
    Route::get('/faqs/delete/{id}', 'FAQController@delete')->name('admin.faq.delete');

    ######## Request Partner Listing ########
    Route::get('/request-for-partner', 'AdminOwesController@requestForPartner')->name('admin.requser-for-partner');

    ######## Feedback Listing ########
    Route::get('/feedback', 'AdminOwesController@feedback')->name('admin.feedback');

    ###### Transaction #########
    Route::get('/transaction/all-transaction', 'TransactionController@index')->name('admin.all-transaction');

    ###### Cupon Management #########
    Route::get('/coupon/coupon-list', 'CouponController@index')->name('admin.coupon-list');
    Route::get('/coupon/get-coupon/{id}', 'CouponController@getCoupon')->name('admin.coupon.get');
    Route::post('/coupon/save', 'CouponController@save')->name('admin.coupon.save');
    Route::get('/coupon/delete/{id}', 'CouponController@delete')->name('admin.coupon.delete');

    ####### Theme Management ########
    Route::get('/theme-settings', 'ThemeManagementController@index')->name('admin.theme-management');
    Route::post('/theme/save-settings/{type}', 'ThemeManagementController@saveSetting')->name('admin.theme.save');
    Route::get('/theme-settings/benifits', 'ThemeManagementController@benifits')->name('admin.theme.benifits');
    Route::get('/theme-settings/benifits/get/{id}', 'ThemeManagementController@getBenifit')->name('admin.theme.benifits-get');
    Route::post('/theme-settings/benifits/save', 'ThemeManagementController@save')->name('admin.theme.benifits-save');

    ###### Contact #########
    Route::get('/contact/contact-list', 'ContactController@index')->name('admin.contact-list');
    Route::get('/contact/get/{id}', 'ContactController@getContact')->name('admin.contact-get');

    ###### Review #########
    Route::get('/reviews/all-review', 'ReviewController@index')->name('admin.all-review');
    Route::get('/review/change-status/{id}', 'ReviewController@changeStatus')->name('admin.review.status');

    ###### Withdrawal #########
    Route::get('/withdrawal/all-withdrawal', 'WithdrawalsController@index')->name('admin.all-withdrawal');
    Route::get('/withdrawal/get/{id}', 'WithdrawalsController@get')->name('admin.withdrawal.get');
    Route::post('/withdrawal/save', 'WithdrawalsController@save')->name('admin.withdrawal.save');

    ###### Admin Owes #########
    Route::get('/admin-owes/unpaid-commission', 'AdminOwesController@unpaid')->name('admin.unpaid-commission');
    Route::get('/admin-owes/paid-commission', 'AdminOwesController@paid')->name('admin.paid-commission');
    Route::get('/admin-owes/{type}/invoice/{id}', 'AdminOwesController@commissionInvoice')->name('admin.unpaid-commission-invoice');

    Route::get('/admin-owes/change-unpaid-status/{id}', 'AdminOwesController@changeUnpaidStatus')->name('admin.unpaid.status');
    Route::get('/admin-owes/change-paid-status/{id}', 'AdminOwesController@changePaidStatus')->name('admin.paid.status');
    Route::get('/admin-owes/change-paid-status/{id}', 'AdminOwesController@changePaidStatus')->name('admin.paid.status');


    ###### Booking #########
    Route::get('/booking/all-booking', 'BookingController@index')->name('admin.all-booking');
    Route::get('/booking/booking-details/{booking_id}','BookingController@bookingDetails')->name('admin.booking-details');
    Route::post('booking/assign-employee','BookingController@assignEmployee')->name('admin.assign-employee');
    Route::post('booking/update-status','BookingController@updateStatus')->name('admin.updateStatuse');
    Route::get('booking/invoice/{booking_id}','BookingController@printInvoice')->name('admin.printInvoice');


    ###### Withdrawal Method #########
    Route::get('/withdrawal/all-withdrawal-method', 'WithdrawalsMethodController@index')->name('admin.all-withdrawal-method');
    Route::get('/withdrawal-method/get/{id}', 'WithdrawalsMethodController@get')->name('admin.withdrawal-method.get');
    Route::post('/withdrawal-method/save', 'WithdrawalsMethodController@save')->name('admin.withdrawal-method.save');
    Route::get('/withdrawal-method/delete/{id}', 'WithdrawalsMethodController@delete')->name('admin.withdrawal-method.delete');
    Route::post('/withdrawal-method/status', 'WithdrawalsMethodController@updateStatus')->name('admin.withdrawal-method.status');

    Route::get('notifications','NotificationController@index');
    Route::get('notificaiton/mark-as-read/{id}','NotificationController@markAsRead');
    Route::get('notificaiton/read-all','NotificationController@readAll');


    ############ Newsletter #############
    Route::get('newsletter/newsletter-list','NewsletterController@index')->name('admin.newsletter');

	###### Report Complaints #########
    Route::get('/reports/reports-list', 'ReportComplaintController@index')->name('admin.reports-list');
    Route::get('/reports/get/{id}', 'ReportComplaintController@getReports')->name('admin.reports-get');

    ############# Partner #############
    Route::get('/seo_partners/partner_list', 'UserController@seoAllPartner')->name('admin.seo.partners');
    Route::get('/seo_partners/stats', 'UserController@seoPartnersStats')->name('admin.seo.partners.stats');
    Route::get('/seo-partners-stats-ajax','UserController@seoPartnersStatsAjax')->name('seo.partners.stats.ajax');


    Route::get('/seo_partners/numbers', 'UserController@seoAllPartnerAndNumbers');
    Route::get('/seo_partners/LandLinenumbers', 'UserController@seoAllPartnerAndLandLineNumbers');

    Route::post('/seo_partner/edit_partner', 'UserController@updateSEOPartners')->name('admin.seo.updateSEOPartners');
    Route::get('/seo_partner/delete-partner/{id}', 'UserController@deleteSeoPartner')->name('admin.seo.deletePartner');
    Route::any('/seo_partner/delete-multi-seo-partners', 'UserController@multiDeleteSeoPartners')->name('admin.seo.multiDeleteSeoPartners');


});

