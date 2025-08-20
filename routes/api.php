<?php

use App\Http\Controllers\Api\V1\Auth\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// Route::group(['middleware' => 'ChangeLang', 'prefix' => 'api'], function () {

//     /* ------------------------------------- Auth routes --------------------------------- */
//     Route::group(['middleware' => 'OAuth2'], function () {
//         Route::post('users/register', [UserAuthController::class, 'register']);
//         Route::post('users/login', [UserAuthController::class, 'login']);
//         // Route::post('users/resend_otp_code', [UserAuthController::class, 'resendOtpCode']);
//         Route::post('users/check_otp', [UserAuthController::class, 'checkOtp']);
//         // Route::post('users/reset_password', [UserAuthController::class, 'resetPassword']);

//         Route::post('password/forgot-password', [UserAuthController::class,'forgotPassword']);
//         Route::post('password/reset', [UserAuthController::class, 'passwordReset']);
//     });
//     /* ------------------------------------- End Auth routes --------------------------------- */

//     /* ------------------------------------- Users API's --------------------------------- */
//     Route::group(['middleware' => ['auth:api']], function(){
//         Route::group(['prefix' => 'users', 'as' => 'users'], function () {
//             Route::post('logout', [UserAuthController::class, 'logout']);

//         });
//     });
//     /* ------------------------------------- End Users API's --------------------------------- */
// });