<?php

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

use App\Http\Controllers\AssetController;
use App\Http\Controllers\MediaController;
use Spatie\Sitemap\SitemapGenerator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App as FacadeApp; // App-এর বদলে FacadeApp ব্যবহার করুন
use App\Http\Controllers\Front\FrontendController;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\LicenseController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\AdminTicketController; // এটি আপনার web.php এর উপরে যোগ করুন
use App\Http\Controllers\User\UserResetController;
use App\Http\Controllers\User\ClientController;

// Uploaded images — always served via Laravel (works on cPanel without public_html/assets write access).
Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*');

// Legacy static assets fallback.
Route::get('/assets/{path}', [AssetController::class, 'show'])->where('path', '.*');









// License verification API – 60 requests per minute (DDoS protection)
Route::post('/api/verify-license', [LicenseController::class, 'verifyLicense'])
    ->middleware('throttle:60,1')
    ->name('api.verify.license');

// Auto-sync: client script নিজে থেকে license key fetch করার জন্য
Route::get('/api/fetch-license', [LicenseController::class, 'fetchLicense'])
    ->middleware('throttle:20,1')
    ->name('api.fetch.license');

Route::group(['prefix' => 'admin', 'middleware' => ['auth:admin', 'admin.otp']], function() {
    Route::get('/payments', [\App\Http\Controllers\Admin\PaymentManageController::class, 'index'])->name('admin.payments.index');
    Route::post('/payments/{id}/approve', [\App\Http\Controllers\Admin\PaymentManageController::class, 'approve'])->name('admin.payments.approve');
    Route::post('/payments/{id}/reject', [\App\Http\Controllers\Admin\PaymentManageController::class, 'reject'])->name('admin.payments.reject');
    Route::post('/payments/{id}/delete', [\App\Http\Controllers\Admin\PaymentManageController::class, 'destroy'])->name('admin.payments.destroy');
    Route::post('/payments/delete-selected', [\App\Http\Controllers\Admin\PaymentManageController::class, 'destroyBulk'])->name('admin.payments.destroy-bulk');
    Route::post('/payments/delete-all', [\App\Http\Controllers\Admin\PaymentManageController::class, 'destroyAll'])->name('admin.payments.destroy-all');
    Route::get('/payments/sms-logs', [\App\Http\Controllers\Admin\PaymentManageController::class, 'smsLogs'])->name('admin.payments.sms-logs');
    Route::get('/payments/app-qr-login', [\App\Http\Controllers\Admin\CreativePayAppQrController::class, 'index'])->name('admin.payments.app-qr');
    Route::post('/payments/app-qr-login/generate', [\App\Http\Controllers\Admin\CreativePayAppQrController::class, 'generate'])->name('admin.payments.app-qr.generate');
});


// CreativePay – নিজস্ব পেমেন্ট চেকআউট
Route::get('/pay/{invoice}', [\App\Http\Controllers\Payment\CheckoutController::class, 'show'])->name('payment.checkout.show');
Route::post('/pay/{invoice}', [\App\Http\Controllers\Payment\CheckoutController::class, 'submit'])->name('payment.checkout.submit');
Route::get('/pay/{invoice}/status', [\App\Http\Controllers\Payment\CheckoutController::class, 'status'])->name('payment.checkout.status');
Route::get('/pay/{invoice}/cancel', [\App\Http\Controllers\Payment\CheckoutController::class, 'cancel'])->name('payment.checkout.cancel');
Route::post('/pay/{invoice}/gateway/{method}', [\App\Http\Controllers\Payment\CheckoutController::class, 'gateway'])->name('payment.checkout.gateway');
Route::get('/pay/{invoice}/gateway/{method}/callback', [\App\Http\Controllers\Payment\CheckoutController::class, 'gatewayCallback'])->name('payment.checkout.gateway.callback');










// অ্যাডমিন ক্রন জব / শিডিউলড টাস্ক (সাইডবার থেকে এক্সেস)
Route::group(['prefix' => 'admin', 'middleware' => ['auth:admin', 'admin.otp']], function() {
    Route::get('/cron-jobs', [\App\Http\Controllers\Admin\CronJobController::class, 'index'])->name('admin.cron.index');
    Route::post('/cron-jobs/run', [\App\Http\Controllers\Admin\CronJobController::class, 'run'])->name('admin.cron.run');

    // Product subscription default nameservers (generalsettings)
    Route::get('/nameservers', [\App\Http\Controllers\Admin\NameserverController::class, 'edit'])->name('admin.nameservers.edit');
    Route::post('/nameservers', [\App\Http\Controllers\Admin\NameserverController::class, 'update'])->name('admin.nameservers.update');
});

/*
|--------------------------------------------------------------------------
| Static Pages Routes
|--------------------------------------------------------------------------
*/
Route::get('/privacy-policy', [App\Http\Controllers\PageController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('/terms-of-service', [App\Http\Controllers\PageController::class, 'termsOfService'])->name('terms.service');
Route::get('/data-deletion', [App\Http\Controllers\PageController::class, 'dataDeletion'])->name('data.deletion');
Route::get('/about-us', [App\Http\Controllers\PageController::class, 'aboutUs'])->name('about.us');
Route::get('/contact-us', [App\Http\Controllers\PageController::class, 'contactUs'])->name('contact.us');



// অ্যাডমিন ইমপার্সোনেশন থেকে ফিরে আসার রাউট (web auth guard দিয়ে, কারণ তখন ইউজার হিসেবে লগইন থাকে)
Route::get('/admin/return-to-admin', 'Admin\StaffController@returnToAdmin')->name('admin.return_to_admin')->middleware('auth');

Route::get('/admin/pos/download/{order_number}', [PosController::class, 'downloadInvoice'])->name('admin.pos.download');
// --- Frontend / Public Routes ---
// ইনভয়েস লাইভ দেখার রাউট (এটি সবার জন্য উন্মুক্ত থাকবে)
// সংশোধিত রাউট
Route::get('/invoice/live/{order_number}', [\App\Http\Controllers\Front\FrontendController::class, 'liveInvoice'])->name('frontend.invoice.live');
// --- Admin Private Routes (Authenticated) ---
Route::group(['prefix' => 'admin', 'middleware' => ['auth:admin', 'admin.otp']], function() {

    // POS & Invoice Management
    Route::get('/pos/create', [PosController::class, 'index'])->name('admin.pos.index'); // পস সেল পেজ
    Route::post('/pos/store', [PosController::class, 'store'])->name('admin.pos.store'); // সেল সেভ করা
    Route::get('/pos/invoices', [PosController::class, 'allInvoices'])->name('admin.pos.invoices'); // সকল ইনভয়েস তালিকা
    Route::post('/pos/due-collect/{id}', [PosController::class, 'collectDue'])->name('admin.pos.due_collect'); // বকেয়া সংগ্রহ
    Route::post('/pos/payment-status/{id}', [PosController::class, 'updatePaymentStatus'])->name('admin.pos.payment_status');

    // Customer Management
    Route::resource('customer', CustomerController::class)->names([
        'index' => 'admin.customer.index',
        'edit' => 'admin.customer.edit',
        'update' => 'admin.customer.update',
        'destroy' => 'admin.customer.destroy',
    ]);

    // Expense Management
    Route::resource('expense', ExpenseController::class)->names([
        'index' => 'admin.expense.index',
        'store' => 'admin.expense.store',
    ]);

    // Fund & Report Management
    Route::get('/report/fund-statement', [ReportController::class, 'fundStatement'])->name('admin.report.fund'); // ফান্ড স্টেটমেন্ট
    Route::post('/report/fund-add', [ReportController::class, 'addMoney'])->name('admin.report.fund_add'); // ফান্ডে টাকা জমা
    Route::post('/report/fund-withdraw', [ReportController::class, 'withdrawMoney'])->name('admin.report.fund_withdraw'); // ফান্ড থেকে উত্তোলন

});











Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth:admin', 'admin.otp']], function() {
    
    // টিকেট তালিকা
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    
    // টিকেট ভিউ এবং চ্যাট
    Route::get('/tickets/view/{id}', [AdminTicketController::class, 'view'])->name('tickets.view');
    
    // অ্যাডমিন রিপ্লাই (মেসেজ সেন্ড)
    Route::post('/tickets/reply/{id}', [AdminTicketController::class, 'reply'])->name('tickets.reply');
    
    // টিকেট ডিলিট
    Route::get('/tickets/delete/{id}', [AdminTicketController::class, 'delete'])->name('tickets.delete');

    // [NEW] স্ট্যাটাস আপডেট (Pending/Replied/Closed)
    Route::post('/tickets/status/{id}', [AdminTicketController::class, 'updateStatus'])->name('tickets.status');
    
    // [NEW] অটোমেটিক নতুন মেসেজ চেক (AJAX Polling)
    Route::get('/tickets/check-new/{id}', [AdminTicketController::class, 'checkNewMessages'])->name('tickets.check_new');

    // Website Live Chat (visitor ↔ admin)
    Route::get('/live-chat', [\App\Http\Controllers\Admin\LiveChatAdminController::class, 'index'])->name('live-chat.index');
    Route::get('/live-chat/{id}', [\App\Http\Controllers\Admin\LiveChatAdminController::class, 'show'])->name('live-chat.show');
    Route::post('/live-chat/{id}/reply', [\App\Http\Controllers\Admin\LiveChatAdminController::class, 'reply'])->name('live-chat.reply');
    Route::get('/live-chat/{id}/poll', [\App\Http\Controllers\Admin\LiveChatAdminController::class, 'poll'])->name('live-chat.poll');
    Route::get('/live-chat/{id}/close', [\App\Http\Controllers\Admin\LiveChatAdminController::class, 'close'])->name('live-chat.close');
    Route::get('/live-chat/{id}/reopen', [\App\Http\Controllers\Admin\LiveChatAdminController::class, 'reopen'])->name('live-chat.reopen');
    Route::get('/live-chat/{id}/delete', [\App\Http\Controllers\Admin\LiveChatAdminController::class, 'destroy'])->name('live-chat.destroy');
});




Route::group(['prefix' => 'admin', 'middleware' => ['auth:admin', 'admin.otp']], function() {
    Route::resource('team', 'App\Http\Controllers\Admin\TeamController')->names('admin.team');

    Route::get('/media', [\App\Http\Controllers\Admin\MediaLibraryController::class, 'index'])->name('admin.media.index');
    Route::get('/media/list', [\App\Http\Controllers\Admin\MediaLibraryController::class, 'list'])->name('admin.media.list');
    Route::post('/media/upload', [\App\Http\Controllers\Admin\MediaLibraryController::class, 'store'])->name('admin.media.store');
    Route::post('/media/delete', [\App\Http\Controllers\Admin\MediaLibraryController::class, 'destroy'])->name('admin.media.destroy');
});
Route::group(['prefix' => 'admin', 'middleware' => ['auth:admin', 'admin.otp']], function() {
    Route::resource('counter', 'App\Http\Controllers\Admin\CounterController')->names('admin.counter');
});

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth:admin', 'admin.otp']], function() {
    Route::resource('portfolio-category', 'App\Http\Controllers\Admin\PortfolioCategoryController');
    Route::resource('portfolio', 'App\Http\Controllers\Admin\PortfolioController');
    Route::resource('blog', \App\Http\Controllers\Admin\BlogController::class)->except(['show']);
	Route::resource('pricing', 'App\Http\Controllers\Admin\PricingPlanController');

    Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class)->except(['show', 'destroy']);
    Route::get('courses/{course}/delete', [\App\Http\Controllers\Admin\CourseController::class, 'destroy'])->name('courses.destroy');
    Route::get('courses/{course}/lessons', [\App\Http\Controllers\Admin\CourseLessonController::class, 'index'])->name('courses.lessons.index');
    Route::get('courses/{course}/lessons/create', [\App\Http\Controllers\Admin\CourseLessonController::class, 'create'])->name('courses.lessons.create');
    Route::post('courses/{course}/lessons', [\App\Http\Controllers\Admin\CourseLessonController::class, 'store'])->name('courses.lessons.store');
    Route::get('courses/{course}/lessons/{lesson}/edit', [\App\Http\Controllers\Admin\CourseLessonController::class, 'edit'])->name('courses.lessons.edit');
    Route::put('courses/{course}/lessons/{lesson}', [\App\Http\Controllers\Admin\CourseLessonController::class, 'update'])->name('courses.lessons.update');
    Route::get('courses/{course}/lessons/{lesson}/delete', [\App\Http\Controllers\Admin\CourseLessonController::class, 'destroy'])->name('courses.lessons.destroy');
});





// Service Section Routes
Route::group(['prefix' => 'admin', 'middleware' => ['auth:admin', 'admin.otp']], function() {
    
    // এখানে except(['show']) যোগ করা হয়েছে যাতে লারাভেল show মেথড না খোঁজে
    Route::resource('service', \App\Http\Controllers\Admin\ServiceController::class, ['except' => ['show']])->names([
        'index'   => 'admin.service.index',
        'create'  => 'admin.service.create',
        'store'   => 'admin.service.store',
        'edit'    => 'admin.service.edit',
        'update'  => 'admin.service.update',
        'destroy' => 'admin.service.destroy',
    ]);

// ৩. About সেকশন (অনলাইন ব্যবসার সহযোগী) এডিট ও আপডেট রাউট
    Route::get('about-section/edit', [\App\Http\Controllers\Admin\ServiceController::class, 'editAboutSection'])->name('admin.about.edit');
    Route::post('about-section/update', [\App\Http\Controllers\Admin\ServiceController::class, 'updateAboutSection'])->name('admin.about.update');

    Route::get('inqord-home/{section?}', [\App\Http\Controllers\Admin\InqordHomeController::class, 'edit'])->name('admin.inqord-home.edit');
    Route::post('inqord-home/{section}', [\App\Http\Controllers\Admin\InqordHomeController::class, 'update'])->name('admin.inqord-home.update');
    Route::post('inqord-home/{section}/reset', [\App\Http\Controllers\Admin\InqordHomeController::class, 'reset'])->name('admin.inqord-home.reset');

    Route::get('frontend-theme', [\App\Http\Controllers\Admin\FrontendThemeController::class, 'edit'])->name('admin.frontend-theme.edit');
    Route::post('frontend-theme', [\App\Http\Controllers\Admin\FrontendThemeController::class, 'update'])->name('admin.frontend-theme.update');
    Route::post('frontend-theme/reset', [\App\Http\Controllers\Admin\FrontendThemeController::class, 'reset'])->name('admin.frontend-theme.reset');

    Route::get('route-guide', [\App\Http\Controllers\Admin\RouteGuideController::class, 'index'])->name('admin.route-guide.index');
    

});

// অ্যাডমিন এরিয়া (Consultancy & Contact Management)
Route::group(['prefix' => 'admin', 'middleware' => ['auth:admin', 'admin.otp']], function() {
    
    // Consultancy Routes
    Route::get('/consultancy', [\App\Http\Controllers\Admin\ConsultancyController::class, 'index'])->name('admin.consultancy.index');
    Route::get('/consultancy/status/{id}/{status}', [\App\Http\Controllers\Admin\ConsultancyController::class, 'status'])->name('admin.consultancy.status');
    Route::get('/consultancy/delete/{id}', [\App\Http\Controllers\Admin\ConsultancyController::class, 'destroy'])->name('admin.consultancy.delete');
    
    // Contact Message Routes
    Route::get('/contact-messages', [\App\Http\Controllers\Admin\ContactController::class, 'index'])->name('admin.contact.index');
    Route::get('/contact/delete/{id}', [\App\Http\Controllers\Admin\ContactController::class, 'destroy'])->name('admin.contact.delete');

});

// ফ্রন্টএন্ড সাবমিট রাউটস (ফাইলের শেষে যোগ করুন)
Route::post('/free-consultant/store', [\App\Http\Controllers\Admin\ConsultancyController::class, 'storeConsultancy'])->name('frontend.consultancy.store');
Route::post('/contact-submit', [\App\Http\Controllers\Admin\ContactController::class, 'store'])->name('frontend.contact.store');

// Frontend live chat (visitor ↔ admin)
Route::get('/live-chat/bootstrap', [\App\Http\Controllers\Frontend\LiveChatController::class, 'bootstrap'])->name('frontend.live-chat.bootstrap');
Route::post('/live-chat/send', [\App\Http\Controllers\Frontend\LiveChatController::class, 'send'])
    ->middleware('throttle:60,1')
    ->name('frontend.live-chat.send');
Route::get('/live-chat/poll', [\App\Http\Controllers\Frontend\LiveChatController::class, 'poll'])->name('frontend.live-chat.poll');

Route::redirect('admin', 'admin/login');

Route::get('/service', function () {
    return view('frontend.service');
});

Route::get('/about', function () {
    return view('frontend.about');
});

Route::get('/portfolio', function () {
    return view('frontend.portfolio');
});

Route::get('/subscription/pay/{license}', [\App\Http\Controllers\SubscriptionPayController::class, 'start'])
    ->middleware('throttle:10,1')->name('subscription.pay');
Route::match(['get', 'post'], '/subscription/pay-done', [\App\Http\Controllers\SubscriptionPayController::class, 'done'])->name('subscription.pay.done');
Route::get('/license-notice.js', [\App\Http\Controllers\LicenseNoticeController::class, 'script'])->name('license.notice.script');
Route::get('/api/license-notice', [\App\Http\Controllers\LicenseNoticeController::class, 'status'])
    ->middleware('throttle:60,1')->name('license.notice.status');

Route::get('/blog', [\App\Http\Controllers\Frontend\BlogController::class, 'index'])->name('front.blog.index');
Route::get('/blog/{slug}', [\App\Http\Controllers\Frontend\BlogController::class, 'show'])->name('front.blog.show');

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth:admin', 'admin.otp']], function() {
    
    // ১. প্রথমে ডাটাসমূহ আনার জন্য এই AJAX রাউটটি বসান
    Route::get('products/datatables', [\App\Http\Controllers\Admin\ProductController::class, 'datatables'])->name('products.datatables');
    // প্রোডাক্ট ম্যানেজমেন্টের জন্য রিসোর্স রাউট (index, create, store, edit, update, destroy সব আছে)
    Route::resource('products', 'App\Http\Controllers\Admin\ProductController');

    // প্রোডাক্ট অর্ডার ম্যানেজমেন্ট
    Route::get('product-orders', [\App\Http\Controllers\Admin\ProductOrderController::class, 'index'])->name('product-orders.index');
    Route::post('product-orders/{order}/grant-drive', [\App\Http\Controllers\Admin\ProductOrderController::class, 'grantDriveAccess'])->name('product-orders.grant-drive');
    Route::post('product-orders/{order}/reset-downloads', [\App\Http\Controllers\Admin\ProductOrderController::class, 'resetDownloads'])->name('product-orders.reset-downloads');
    
});

// ফ্রন্টএন্ড ডিটেইলস পেজ রাউট (স্লাগ সহ)
Route::get('/product/{slug}', [App\Http\Controllers\Front\FrontendController::class, 'productDetails'])->name('frontend.product.details');

// Team Route (সংশোধিত)
Route::get('/team', [\App\Http\Controllers\Front\FrontendController::class, 'team'])->name('frontend.team');
Route::get('/freeconsultant', function () {
    return view('frontend.freeconsultant');
});
Route::get('/contact', function () {
    return view('frontend.contact');
});

// নাম 'front.pricing' থেকে পরিবর্তন করে 'frontend.pricing' করা হলো
Route::get('/priceing', [\App\Http\Controllers\Front\FrontendController::class, 'pricing'])->name('frontend.pricing');





 



Route::get('/language/{id}', function ($id) {
    $language = DB::table('languages')->find($id);

    if ($language) {
        Session::put('language', $language->id);
        Session::put('locale', $language->code ?? 'en'); // উদাহরণ: 'en' বা 'bn'
        App::setLocale($language->code ?? 'en');
    }

    return redirect()->back();
})->name('front.language.change');



Route::prefix('admin')->group(function(){
    Route::get('/login','Admin\LoginController@loginForm')->name('admin.loginForm');
    Route::post('/login','Admin\LoginController@login')->middleware('throttle:10,1')->name('admin.login');
    Route::post('/login/otp','Admin\LoginController@loginOtp')->middleware('throttle:15,10')->name('admin.login.otp');
    Route::post('/login/otp/resend','Admin\LoginController@loginOtpResend')->middleware('throttle:5,10')->name('admin.login.otp.resend');

    Route::get('/forgot', 'Admin\LoginController@showForgotForm')->name('admin.forgot');
    Route::post('/forgot', 'Admin\LoginController@forgot')->middleware('throttle:5,10')->name('admin.forgot.submit');
    Route::post('/forgot/verify', 'Admin\LoginController@forgotVerify')->middleware('throttle:15,10')->name('admin.forgot.verify');
    Route::post('/forgot/resend', 'Admin\LoginController@forgotResend')->middleware('throttle:5,10')->name('admin.forgot.resend');
    Route::post('/forgot/reset', 'Admin\LoginController@forgotReset')->middleware('throttle:10,10')->name('admin.forgot.reset');



    Route::group(['middleware' => 'permissions:languages'], function () {

        //------------Language area--------------
        Route::get('/language/datatables','Admin\LanguageController@datatables')->name('language.datatables');
        Route::get('/add-language','Admin\LanguageController@index')->name('admin.language.index');
        Route::get('/add-language/create','Admin\LanguageController@create')->name('admin.language.create');
        Route::post('/add-language','Admin\LanguageController@store')->name('admin.language.store');
        Route::get('/add-language/edit/{id}','Admin\LanguageController@edit')->name('admin.language.edit');
        Route::post('/add-language/update/{id}','Admin\LanguageController@update')->name('admin.language.update');
        Route::get('/add-language/delete/{id}','Admin\LanguageController@delete')->name('admin.language.delete');
        Route::get('/languages/status/{id}', 'Admin\LanguageController@status')->name('admin.language.status');
        //------------Language area end--------------


        //-------------Admin Language Area--------------
        Route::get('/admin-language/datatables','Admin\AdminLanguageController@datatables')->name('admin_language.datatables');
        Route::get('/admin-add-language','Admin\AdminLanguageController@index')->name('admin.admin_language.index');
        Route::get('/admin-add-language/create','Admin\AdminLanguageController@create')->name('admin.admin_language.create');
        Route::post('/admin-add-language','Admin\AdminLanguageController@store')->name('admin.admin_language.store');
        Route::get('/admin-add-language/edit/{id}','Admin\AdminLanguageController@edit')->name('admin.admin_language.edit');
        Route::post('/admin-add-language/update/{id}','Admin\AdminLanguageController@update')->name('admin.admin_language.update');
        Route::get('/admin-add-language/delete/{id}','Admin\AdminLanguageController@delete')->name('admin.admin_language.delete');
        Route::get('/admin-languages/status/{id}', 'Admin\AdminLanguageController@status')->name('admin.admin_language.status');
        //-------------Admin Language Area--------------
    });





    Route::group(['middleware' => 'permissions:general_settings'], function () {

        //------------General Settings-----------
        Route::post('/generalsettings/update','Admin\GeneralSettingsController@update')->name('admin.generalsettings.update');
        Route::get('/generalsettings/logo','Admin\GeneralSettingsController@logo')->name('admin.generalsettings.logo');
        Route::get('/generalsettings/favicon','Admin\GeneralSettingsController@favicon')->name('admin.generalsettings.favicon');
        Route::get('/generalsettings/website/content','Admin\GeneralSettingsController@websiteContent')->name('admin.generalsettings.websiteContent');
        Route::get('/generalsettings/footer','Admin\GeneralSettingsController@footer')->name('admin.generalsettings.footer');
        Route::get('/generalsettings/error/page','Admin\GeneralSettingsController@errorPage')->name('admin.generalsettings.errorPage');
        Route::get('/generalsettings/popular/tags','Admin\GeneralSettingsController@popularTags')->name('admin.generalsettings.popularTags');

        Route::get('/generalsettings/tawakto/{x}','Admin\GeneralSettingsController@tawkto')->name('admin.generalsettings.tawkto');
        Route::get('/generalsettings/disqus/{x}','Admin\GeneralSettingsController@disqus')->name('admin.generalsettings.disqus');
        Route::get('/generalsettings/smtp/{x}','Admin\GeneralSettingsController@smtp')->name('admin.generalsettings.smtp');
        Route::Get('/generalsettings/capcha/{x}','Admin\GeneralSettingsController@capcha')->name('admin.generalsettings.capcha');
        Route::Get('/generalsettings/emailverfication/{x}','Admin\GeneralSettingsController@emailVerfication')->name('admin.generalsettings.emailverfication');


        //-------------Language Base Logo Area----------------
        Route::get('/language/logo/datatables','Admin\LogoController@datatables')->name('admin.languagelogo.datatables');
        Route::get('/language/logo','Admin\LogoController@index')->name('admin.languagelogo.index');
        Route::get('/language/logo/create','Admin\LogoController@create')->name('admin.languagelogo.create');
        Route::post('/language/logo','Admin\LogoController@store')->name('admin.languagelogo.store');
        Route::get('/language/logo/edit/{id}','Admin\LogoController@edit')->name('admin.languagelogo.edit');
        Route::post('/language/logo/update/{id}','Admin\LogoController@update')->name('admin.languagelogo.update');
        Route::get('/language/logo/delete/{id}','Admin\LogoController@delete')->name('admin.languagelogo.delete');
        //-------------Language Base Logo Area----------------

        //------------General Settings-----------
    });



    Route::group(['middleware' => 'permissions:seo_tools'], function () {

        //------------Seo Management-------------
        Route::post('seo/update','Admin\SeoController@update')->name('seo.update');
        Route::get('seo/google-analytics','Admin\SeoController@googleAnalytics')->name('seo.google.analytics');
        Route::get('seo/meta-keywords','Admin\SeoController@metaKeywords')->name('seo.meta.keywords');
        //------------Seo Management-------------
    });


    Route::group(['middleware' => 'permissions:social_settings'], function () {

        //-------------SocialSettings Manage-----------
        Route::post('social-settings/update','Admin\SocialSettingsController@update')->name('social.settings.update');
        Route::get('social-settings/google','Admin\SocialSettingsController@google')->name('social.settings.google');
        Route::get('social-settings/facebook','Admin\SocialSettingsController@facebook')->name('social.settings.facebook');
        //-------------SocialSettings Manage-----------

        //-------------SocialLink Manage-------------
        Route::get('social-link/datatables','Admin\SocialLinkController@datatables')->name('social.link.datatables');
        Route::get('social-link','Admin\SocialLinkController@index')->name('social.link.index');
        Route::get('social-link/create','Admin\SocialLinkController@create')->name('social.link.create');
        Route::post('social-link','Admin\SocialLinkController@store')->name('social.link.store');
        Route::get('social-link/edit/{id}','Admin\SocialLinkController@edit')->name('social.link.edit');
        Route::post('social-link/update/{id}','Admin\SocialLinkController@update')->name('social.link.update');
        Route::get('social-link/delete/{id}','Admin\SocialLinkController@delete')->name('social.link.delete');
        //-------------SocialLink Manage-------------
    });




    Route::group(['middleware' => 'permissions:emails_settings'], function () {

        //---------------Email Manage-------------------
        Route::get('email/config','Admin\EmailController@config')->name('admin.email.config');
        Route::get('email/group','Admin\EmailController@group')->name('admin.email.group');
        Route::post('email/group','Admin\EmailController@groupmailsend')->name('admin.email.groupmailsend');
        //---------------Email Manage-------------------
    });


    Route::group(['middleware' => 'permissions:newsLetter'], function () {

        //---------------Subscriber----------------------
        Route::get('/subscriber/datatables','Admin\SubscriberController@datatables')->name('admin.subscriber.datatables');
        Route::get('/subscriber','Admin\SubscriberController@index')->name('admin.subscriber.index');
        Route::get('/subscriber/download','Admin\SubscriberController@download')->name('admin.subscriber.download');
        Route::get('/send-mail','Admin\SubscriberController@email')->name('admin.subscriber.email');
        Route::post('/send-mail','Admin\SubscriberController@sendemail')->name('admin.subscriber.sendemail');
        //---------------Subscriber----------------------
    });


    Route::group(['middleware' => 'permissions:role_management'], function () {

        //----------------Role Management-----------------
        Route::get('/role/datatables','Admin\RoleController@datatables')->name('admin.role.datatables');
        Route::get('/role','Admin\RoleController@index')->name('admin.role.index');
        Route::get('/role/create','Admin\RoleController@create')->name('admin.role.create');
        Route::post('/role','Admin\RoleController@store')->name('admin.role.store');
        Route::get('/role/edit/{id}','Admin\RoleController@edit')->name('admin.role.edit');
        Route::post('/role/update/{id}','Admin\RoleController@update')->name('admin.role.update');
        Route::get('/role/update/{id}','Admin\RoleController@delete')->name('admin.role.delete');
        //----------------Role Management-----------------
    });


    Route::group(['middleware' => 'permissions:user_management'], function () {
        //----------------Staff Management----------------
        Route::get('/user/datatables','Admin\StaffController@datatables')->name('admin.staff.datatables');
        Route::get('/user','Admin\StaffController@index')->name('admin.staff.index');
        Route::get('/user/create','Admin\StaffController@create')->name('admin.staff.create');
        Route::post('/user','Admin\StaffController@store')->name('admin.staff.store');
        Route::get('/user/edit/{id}','Admin\StaffController@edit')->name('admin.staff.edit');
        Route::post('/user/update/{id}','Admin\StaffController@update')->name('admin.staff.update');
        Route::get('/user/delete/{id}','Admin\StaffController@delete')->name('admin.staff.delete');
        // অ্যাডমিন থেকে ইউজার অ্যাকাউন্টে লগইন (Impersonation)
        Route::get('/user/login-as/{id}','Admin\StaffController@loginAsUser')->name('admin.staff.login_as');
        //----------------Staff Management----------------
    });

    Route::group(['middleware' => 'permissions:administration_management'], function () {
        //----------------Staff Management----------------
        Route::get('/administator/datatables','Admin\AdministerController@datatables')->name('admin.administator.datatables');
        Route::get('/administator','Admin\AdministerController@index')->name('admin.administator.index');
        Route::get('/administator/create','Admin\AdministerController@create')->name('admin.administator.create');
        Route::post('/administator/store','Admin\AdministerController@store')->name('admin.administator.store');
        Route::get('/administator/edit/{id}','Admin\AdministerController@edit')->name('admin.administator.edit');
        Route::post('/administator/update/{id}','Admin\AdministerController@update')->name('admin.administator.update');
        Route::get('/administator/delete/{id}','Admin\AdministerController@delete')->name('admin.administator.delete');
        //----------------Staff Management----------------
    });





    Route::group(['middleware' => 'permissions:site_map'], function () {
        Route::get('/sitemaps', 'Admin\SiteMapController@all')->name('admin.sitemap.all');
        Route::get('/sitemap.xml', 'Admin\SiteMapController@index')->name('sitemap.index');
        Route::get('/sitemap/categories.xml', 'Admin\SiteMapController@categories')->name('sitemap.categories');
        Route::get('/sitemap/subcategories.xml', 'Admin\SiteMapController@subcategories')->name('sitemap.subcategories');
        Route::get('/sitemap/posts.xml', 'Admin\SiteMapController@posts')->name('sitemap.posts');
    });

    Route::group(['middleware' => 'permissions:font_option'], function () {
        Route::get('/fonts/datatables','Admin\FontController@datatables')->name('admin.fonts.datatables');
        Route::get('/fonts','Admin\FontController@index')->name('fonts.index');
        Route::get('/fonts/status/{id}', 'Admin\FontController@status')->name('admin.fonts.status');
    });

    Route::group(['middleware' => 'permissions:cache_management'], function () {
        //----------------Cache Management-----------------
        Route::get('/cache','Admin\CacheController@clear')->name('admin.cache.clear');
        //----------------Cache Management-----------------
    });

    Route::get('/logout','Admin\DashboardController@logout')->name('admin.logout');
    Route::get('/dashboard','Admin\DashboardController@index')->name('admin.dashboard');

    Route::get('/profile', 'Admin\DashboardController@profile')->name('admin.profile');
    Route::post('/profile', 'Admin\DashboardController@profileUpdate')->name('admin.profile.update');
    Route::get('/password', 'Admin\DashboardController@passwordreset')->name('admin.password');
    Route::post('/password', 'Admin\DashboardController@changepass')->name('admin.password.update');

    Route::get('/check/movescript', 'Admin\DashboardController@movescript')->name('admin-move-script');
    Route::get('/generate/backup', 'Admin\DashboardController@generate_bkup')->name('admin-generate-backup');
    Route::get('/activation', 'Admin\DashboardController@activation')->name('admin-activation-form');
    Route::post('/activation', 'Admin\DashboardController@activation_submit')->name('admin-activate-purchase');
    Route::get('/clear/backup', 'Admin\DashboardController@clear_bkup')->name('admin-clear-backup');


});

// লাইসেন্স রিনিউ পেমেন্ট কলব্যাক ও সফলতা পেজ – অথেন্টিকেশন ছাড়া
Route::prefix('user')->group(function() {
    Route::get('/license/renew/success', [\App\Http\Controllers\User\ClientController::class, 'licenseRenewPaymentSuccess'])->name('user.license.renew.success');
    Route::post('/license/renew/success', [\App\Http\Controllers\User\ClientController::class, 'licenseRenewPaymentSuccess'])->name('user.license.renew.success.post');
    Route::get('/license/renew/cancel', [\App\Http\Controllers\User\ClientController::class, 'licenseRenewPaymentCancel'])->name('user.license.renew.cancel');
    Route::post('/license/renew/cancel', [\App\Http\Controllers\User\ClientController::class, 'licenseRenewPaymentCancel'])->name('user.license.renew.cancel.post');
    Route::post('/license/renew/webhook', [\App\Http\Controllers\User\ClientController::class, 'licenseRenewPaymentWebhook'])->name('user.license.renew.webhook');
    Route::get('/license/renew/thankyou', [\App\Http\Controllers\User\ClientController::class, 'showLicenseRenewThankYou'])->name('user.license.renew.thankyou');
});

Route::prefix('user')->middleware('auth')->group(function() {

    // ... আপনার আগের রাউটগুলো ...
    Route::get('/dashboard', [\App\Http\Controllers\User\ClientController::class, 'index'])->name('user.dashboard');
    Route::get('/digital-downloads', [\App\Http\Controllers\User\UserDigitalDownloadController::class, 'index'])->name('user.digital-downloads.index');
    Route::get('/digital-downloads/{order}/browse', [\App\Http\Controllers\User\UserDigitalDownloadController::class, 'browse'])
        ->whereNumber('order')
        ->name('user.digital-downloads.browse');
    Route::get('/digital-downloads/{order}/tutorials', [\App\Http\Controllers\User\UserDigitalDownloadController::class, 'tutorials'])
        ->whereNumber('order')
        ->name('user.digital-downloads.tutorials');
    Route::get('/digital-downloads/{order}/file/{fileId}', [\App\Http\Controllers\User\UserDigitalDownloadController::class, 'downloadFile'])
        ->whereNumber('order')
        ->where('fileId', '[A-Za-z0-9_-]+')
        ->name('user.digital-downloads.file');
    Route::get('/services', [\App\Http\Controllers\User\UserServiceController::class, 'index'])->name('user.services.index');
    Route::get('/services/{license}', [\App\Http\Controllers\User\UserServiceController::class, 'show'])->name('user.services.show');

    Route::get('/courses', [\App\Http\Controllers\User\UserCourseController::class, 'index'])->name('user.courses.index');
    Route::get('/courses/{course:slug}/learn', [\App\Http\Controllers\User\UserCourseController::class, 'learn'])->name('user.courses.learn');
    Route::get('/courses/{course:slug}/learn/{lesson}', [\App\Http\Controllers\User\UserCourseController::class, 'learn'])->name('user.courses.learn.lesson');
    Route::post('/courses/{course:slug}/lesson/{lesson}/complete', [\App\Http\Controllers\User\UserCourseController::class, 'completeLesson'])->name('user.courses.lesson.complete');

    Route::get('/license/renew/{id}', [\App\Http\Controllers\User\ClientController::class, 'renewLicense'])->name('user.license.renew')->where('id', '[0-9]+');

    Route::get('/support-tickets', [\App\Http\Controllers\User\ClientController::class, 'support'])->name('user.support');
    Route::post('/support-tickets', [\App\Http\Controllers\User\ClientController::class, 'createTicket'])->name('user.support.store');
    
    // বিস্তারিত ও রিপ্লাই রাউট
    Route::get('/support-tickets/view/{id}', [\App\Http\Controllers\User\ClientController::class, 'viewTicket'])->name('user.support.view');
    Route::post('/support-tickets/reply/{id}', [\App\Http\Controllers\User\ClientController::class, 'replyTicket'])->name('user.support.reply');

    // =================================================================
    // [MISSING] এই নতুন রাউটটি যোগ করুন (এটি ছাড়া অটো চেক কাজ করবে না)
    // =================================================================
    Route::get('/support-tickets/check-new/{id}', [\App\Http\Controllers\User\ClientController::class, 'checkNewMessages'])->name('user.support.check_new');


    // প্রোফাইল ও লগআউট
    Route::get('/profile', [\App\Http\Controllers\User\ClientController::class, 'profile'])->name('user.profile');
    Route::post('/profile/update', [\App\Http\Controllers\User\ClientController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/logout', [\App\Http\Controllers\User\ClientController::class, 'logout'])->name('user.logout');
});

Route::get('/product/{product:slug}/buy', [\App\Http\Controllers\DigitalProductPurchaseController::class, 'checkoutForm'])->name('digital-product.checkout');
Route::post('/product/{product:slug}/buy', [\App\Http\Controllers\DigitalProductPurchaseController::class, 'checkout'])->name('digital-product.checkout.submit');
Route::match(['get', 'post'], '/digital-product/payment/success', [\App\Http\Controllers\DigitalProductPurchaseController::class, 'paymentSuccess'])->name('digital-product.payment.success');
Route::get('/digital-product/payment/cancel/{product:slug}', [\App\Http\Controllers\DigitalProductPurchaseController::class, 'paymentCancel'])->name('digital-product.payment.cancel');
Route::post('/digital-product/payment/webhook', [\App\Http\Controllers\DigitalProductPurchaseController::class, 'paymentWebhook'])->name('digital-product.payment.webhook');
Route::get('/digital-download/{token}/success', [\App\Http\Controllers\DigitalProductPurchaseController::class, 'orderSuccessPage'])->name('digital-product.order.success');
Route::get('/digital-download/{token}', [\App\Http\Controllers\DigitalProductPurchaseController::class, 'downloadPage'])->name('digital-product.download.page');
Route::get('/digital-download/{token}/file', [\App\Http\Controllers\DigitalProductPurchaseController::class, 'download'])->name('digital-product.download');

Route::get('/courses', [\App\Http\Controllers\Front\CourseController::class, 'index'])->name('frontend.courses.index');
Route::get('/courses/{course:slug}', [\App\Http\Controllers\Front\CourseController::class, 'show'])->name('frontend.courses.show');
Route::post('/courses/{course:slug}/buy', [\App\Http\Controllers\Front\CourseController::class, 'buy'])->name('frontend.courses.buy');
Route::match(['get', 'post'], '/course/payment/success', [\App\Http\Controllers\Front\CourseController::class, 'paymentSuccess'])->name('course.payment.success');
Route::get('/course/payment/cancel/{course:slug}', [\App\Http\Controllers\Front\CourseController::class, 'paymentCancel'])->name('course.payment.cancel');
Route::post('/course/payment/webhook', [\App\Http\Controllers\Front\CourseController::class, 'paymentWebhook'])->name('course.payment.webhook');

Route::get('/','Front\FrontendController@index')->name('frontend.index');
// ২. প্রোডাক্ট স্টোর রাউট
Route::get('/products', [App\Http\Controllers\Front\FrontendController::class, 'products'])->name('frontend.products');

Route::post('the/genius/ocean/2441139', 'Front\FrontendController@subscription');
Route::get('finalize', 'Front\FrontendController@finalize');

Route::post('/subscribers','Front\SubscriberController@store')->name('front.subscribers.store');

Route::get('/contact/refresh_code','Front\FrontendController@refresh_code');
// লগইন পেজ রাউট (GET)
Route::get('/login', [\App\Http\Controllers\Front\RegisterController::class, 'LogReg'])->name('login');

// ইউজার পাসওয়ার্ড রিসেট (OTP সিস্টেম)
Route::group(['prefix' => 'user-reset'], function() {
    Route::get('/request', [UserResetController::class, 'showPhoneForm'])->name('user.forgot.password');
    Route::post('/send-otp', [UserResetController::class, 'sendOtp'])->middleware('throttle:5,10')->name('user.forgot.send');
    Route::get('/otp', [UserResetController::class, 'showOtpForm'])->name('user.otp.verify');
    Route::post('/otp-check', [UserResetController::class, 'verifyOtp'])->middleware('throttle:15,10')->name('user.otp.check');
    Route::get('/confirm', [UserResetController::class, 'showResetForm'])->name('user.password.reset');
    Route::post('/update', [UserResetController::class, 'updatePassword'])->name('user.password.update');
});





Route::post('/register','Front\RegisterController@register')->name('front.register');
Route::get('/register/verify/{token}', 'Front\RegisterController@token')->name('user.register.token');
// লগইন সাবমিট রাউট (POST)
Route::post('/login', [\App\Http\Controllers\Front\LoginController::class, 'login'])->name('front.login');
Route::get('/logout','Front\LoginController@logout')->name('front.logout');


Route::get('auth/{provider}', 'Front\SocialRegisterController@redirectToProvider')->name('social.provider');
Route::get('auth/{provider}/callback', 'Front\SocialRegisterController@handleProviderCallback');



Route::get('/change/language/{id}','Front\FrontendController@language')->name('front.language');
