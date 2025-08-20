<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\CourseController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\InstructorController;
use App\Http\Controllers\Frontend\LibraryController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\StudentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Route::get('/', function () {
//     return view('welcome');
// });
//Auth::routes();

Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]], function(){
    Auth::routes();

    Route::post('send_reset_otp', [ForgotPasswordController::class, 'sendResetOTPCode'])->name('send_reset_otp');
    Route::post('reset_password', [ForgotPasswordController::class, 'resetPassword'])->name('reset_password');
    Route::get('otp_page', [ForgotPasswordController::class, 'otpPage'])->name('otp_page');
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('instructors', [InstructorController::class, 'index'])->name('instructors.index');
    Route::get('instructors/{username}', [InstructorController::class, 'show'])->name('instructors.show');
    Route::get('contact_us', [HomeController::class, 'contactUs'])->name('contact_us');
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{slug}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('course/filter', [CourseController::class , 'search'])->name('courses.search');
    Route::get('privacy_policy', [PageController::class , 'privacyPolicy'])->name('pages.privacy_policy');

    Route::get('library/categories', [LibraryController::class, 'index'])->name('library.categories.index');
    Route::get('library/category/{slug}', [LibraryController::class, 'showCourses'])->name('library.categories.courses');
    Route::get('library/category/course/{slug}', [LibraryController::class, 'showCourseFiles'])->name('library.categories.course.show');
    // Route::get('guest/lesson/video/{id}', [CourseController::class , 'guestLessonVideo'])->name('guest.courses.lesson_video');
    Route::get('lesson/video/{id}', [CourseController::class , 'lessonVideo'])->name('courses.lesson_video');

    Route::group(['middleware' => ['auth:student']], function () {
        Route::get('student/profile', [StudentController::class, 'profile'])->name('student.profile');
        Route::post('student/profile/change_user_name', [StudentController::class, 'changeUserName'])->name('student.profile.change_user_name');
        Route::post('student/profile/change_user_email', [StudentController::class, 'changeUserEmail'])->name('student.profile.change_user_email');
        Route::get('student/courses', [StudentController::class, 'courses'])->name('student.courses');
        Route::post('student/profile/change_user_password', [StudentController::class, 'changeUserPassword'])->name('student.profile.change_user_password');
        Route::get('{course}/{subscription_id}/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::get('checkout/done', [CheckoutController::class, 'done'])->name('checkout.done');
        Route::post('checkout/payment_invoice', [CheckoutController::class, 'paymentInvoice'])->name('checkout.payment_invoice');
    });
});


Route::get('test_send_sms/{phone}', [HomeController::class, 'sendSMSPrivateForTest']);
