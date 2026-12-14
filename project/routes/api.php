<?php

use Illuminate\Http\Request;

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

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('throttle:60,1')->prefix('support/v1')->group(function () {
    Route::get('/status', [\App\Http\Controllers\Api\SupportTicketApiController::class, 'status']);
    Route::get('/tickets', [\App\Http\Controllers\Api\SupportTicketApiController::class, 'index']);
    Route::post('/tickets', [\App\Http\Controllers\Api\SupportTicketApiController::class, 'store'])->middleware('throttle:10,10');
    Route::get('/tickets/{id}', [\App\Http\Controllers\Api\SupportTicketApiController::class, 'show'])->whereNumber('id');
    Route::post('/tickets/{id}/reply', [\App\Http\Controllers\Api\SupportTicketApiController::class, 'reply'])->whereNumber('id')->middleware('throttle:30,10');
    Route::post('/tickets/{id}/close', [\App\Http\Controllers\Api\SupportTicketApiController::class, 'close'])->whereNumber('id');
});

Route::post('/creativepay/sms/ping', [\App\Http\Controllers\Api\CreativePaySmsController::class, 'ping']);
Route::post('/creativepay/sms/ingest', [\App\Http\Controllers\Api\CreativePaySmsController::class, 'ingest']);
Route::get('/creativepay/app/sms-logs', [\App\Http\Controllers\Api\CreativePaySmsController::class, 'index']);

Route::post('/creativepay/app/login', [\App\Http\Controllers\Api\CreativePayAppAuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/creativepay/app/login/otp', [\App\Http\Controllers\Api\CreativePayAppAuthController::class, 'loginOtp'])->middleware('throttle:10,1');
Route::post('/creativepay/app/login/otp/resend', [\App\Http\Controllers\Api\CreativePayAppAuthController::class, 'loginOtpResend'])->middleware('throttle:5,1');
Route::post('/creativepay/app/qr-login', [\App\Http\Controllers\Api\CreativePayAppAuthController::class, 'loginWithQr']);
Route::post('/creativepay/app/logout', [\App\Http\Controllers\Api\CreativePayAppAuthController::class, 'logout']);
Route::get('/creativepay/app/me', [\App\Http\Controllers\Api\CreativePayAppAuthController::class, 'me']);

Route::get('/creativepay/app/summary', [\App\Http\Controllers\Api\CreativePayAppController::class, 'summary']);
Route::get('/creativepay/app/invoices', [\App\Http\Controllers\Api\CreativePayAppController::class, 'invoices']);
Route::post('/creativepay/app/invoices/{id}/approve', [\App\Http\Controllers\Api\CreativePayAppController::class, 'approve']);

Route::get('/creativepay/app/manage/menu', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'menu']);
Route::get('/creativepay/app/dashboard', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'dashboard']);
Route::get('/creativepay/app/manage/alerts', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'alerts']);
Route::get('/creativepay/app/manage/users', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'users']);

Route::get('/creativepay/app/manage/consultancy', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'consultancyIndex']);
Route::post('/creativepay/app/manage/consultancy', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'consultancyStore']);
Route::put('/creativepay/app/manage/consultancy/{id}', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'consultancyUpdate']);
Route::delete('/creativepay/app/manage/consultancy/{id}', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'consultancyDelete']);

Route::get('/creativepay/app/manage/contacts', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'contactIndex']);
Route::post('/creativepay/app/manage/contacts', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'contactStore']);
Route::put('/creativepay/app/manage/contacts/{id}', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'contactUpdate']);
Route::delete('/creativepay/app/manage/contacts/{id}', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'contactDelete']);

Route::get('/creativepay/app/manage/tickets', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'ticketIndex']);
Route::get('/creativepay/app/manage/tickets/{id}', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'ticketShow']);
Route::post('/creativepay/app/manage/tickets', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'ticketStore']);
Route::put('/creativepay/app/manage/tickets/{id}', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'ticketUpdate']);
Route::post('/creativepay/app/manage/tickets/{id}/reply', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'ticketReply']);
Route::put('/creativepay/app/manage/tickets/{id}/status', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'ticketUpdateStatus']);
Route::delete('/creativepay/app/manage/tickets/{id}', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'ticketDelete']);

Route::get('/creativepay/app/manage/live-chat', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'liveChatIndex']);
Route::get('/creativepay/app/manage/live-chat/{id}', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'liveChatShow']);
Route::post('/creativepay/app/manage/live-chat/{id}/reply', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'liveChatReply']);
Route::get('/creativepay/app/manage/live-chat/{id}/poll', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'liveChatPoll']);
Route::put('/creativepay/app/manage/live-chat/{id}/status', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'liveChatUpdateStatus']);
Route::delete('/creativepay/app/manage/live-chat/{id}', [\App\Http\Controllers\Api\CreativePayAppManageController::class, 'liveChatDelete']);

/*
|--------------------------------------------------------------------------
| License verification (public API)
|--------------------------------------------------------------------------
| POST /api/verify-license ও POST /api/log-unauthorized — routes/web.php এ
| সংজ্ঞায়িত (CSRF exempt)। api.php এ ডুপ্লিকেট রাখলে এ রুটগুলো আগে ম্যাচ হয়ে
| পুরনো ক্লায়েন্ট ভেঙে যায়।
|--------------------------------------------------------------------------
*/