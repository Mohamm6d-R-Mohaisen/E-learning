<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\FileController;
use App\Http\Controllers\Admin\GuestQuestionController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PaymentWayController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\SubscriptionFeatureController;
use App\Http\Controllers\Admin\UniversityController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\OrderTrashController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

    /* ------------------------------------- Auth Routes --------------------------------- */
    Route::get('admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('admin/login', [LoginController::class, 'login'])->name('admin.login.post');
    Route::post('admin/logout', [LoginController::class, 'logout'])->name('admin.logout');
    /* ------------------------------------- Admin Dashboard --------------------------------- */
    Route::group(['middleware' => ['auth:admin,instructor', 'admin'], 'prefix' => 'admin', 'as' => 'admin.'], function () {
        // Route::get('home', [HomeController::class, 'index'])->name('home');
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('student-registrations', [HomeController::class, 'getStudentRegistrationData']);
        Route::get('payments-amount', [HomeController::class, 'getPayments']);
        Route::get('orders_students', [HomeController::class, 'orders_students'])->name('orders_students');
        Route::get('orders_students/datatable', [HomeController::class, 'orders_students_datatable'])->name('orders_students.datatable');
        Route::get('orders_students/export', [HomeController::class, 'exportOrderStudents'])->name('orders_students.export');
        Route::get('courses_students/{id}', [HomeController::class, 'courses_students'])->name('courses_students');
        Route::get('courses_students/datatable/{course_id}', [HomeController::class, 'course_students_datatable'])->name('courses_students.datatable');

        /* ------------------------------------- Category Routes --------------------------------- */
        Route::resource('categories', CategoryController::class);
        Route::group(['prefix' => 'categories', 'as' => 'categories.'], function () {
            Route::get('data/datatables', [CategoryController::class , 'datatable'])->name('datatable');
            Route::post('activate/{id}', [CategoryController::class, 'activate'])->name('active');
        });
        /* ------------------------------------- Category Routes --------------------------------- */

        /* ------------------------------------- Course Routes --------------------------------- */
        Route::resource('courses', CourseController::class);
        Route::group(['prefix' => 'courses', 'as' => 'courses.'], function () {
            Route::get('data/datatables', [CourseController::class , 'datatable'])->name('datatable');
            Route::post('activate/{id}', [CourseController::class, 'activate'])->name('active');
        });
        /* ------------------------------------- Course Routes --------------------------------- */

        /* ------------------------------------- Lesson Routes --------------------------------- */
        Route::resource('lessons', LessonController::class);
        Route::group(['prefix' => 'lessons', 'as' => 'lessons.'], function () {
            Route::get('data/datatables', [LessonController::class , 'datatable'])->name('datatable');
            Route::post('activate/{id}', [LessonController::class, 'activate'])->name('active');
        });
        /* ------------------------------------- Lesson Routes --------------------------------- */

        /* ------------------------------------- Slider Routes --------------------------------- */
        Route::resource('sliders', SliderController::class);
        Route::group(['prefix' => 'sliders', 'as' => 'sliders.'], function () {
            Route::get('data/datatables', [SliderController::class , 'datatable'])->name('datatable');
        });
        /* ------------------------------------- Slider Routes --------------------------------- */

        /* ------------------------------------- Admin Routes --------------------------------- */
        Route::resource('admins', AdminController::class);
        Route::group(['prefix' => 'admins', 'as' => 'admins.'], function () {
            Route::get('data/datatables', [AdminController::class, 'datatable'])->name('datatable');
            Route::post('activate/{id}', [AdminController::class, 'activate'])->name('active');
            Route::post('bluck/delete', [AdminController::class , 'bluckDestroy'])->name('bluck_delete');
        });
        /* ------------------------------------- Admin Routes --------------------------------- */

        /* ------------------------------------- Instructors Routes --------------------------------- */
        Route::resource('instructors', InstructorController::class);
        Route::group(['prefix' => 'instructors', 'as' => 'instructors.'], function () {
            Route::get('data/datatables', [InstructorController::class, 'datatable'])->name('datatable');
            Route::post('activate/{id}', [InstructorController::class, 'activate'])->name('active');
            Route::post('bluck/delete', [InstructorController::class , 'bluckDestroy'])->name('bluck_delete');
        });
        /* ------------------------------------- Instructors Routes --------------------------------- */

        /* ------------------------------------- Student Routes --------------------------------- */
        Route::resource('students', StudentController::class);
        Route::group(['prefix' => 'students', 'as' => 'students.'], function () {
            Route::get('data/datatables', [StudentController::class, 'datatable'])->name('datatable');
            Route::post('activate/{id}', [StudentController::class, 'activate'])->name('active');
            Route::post('bluck/delete', [StudentController::class , 'bluckDestroy'])->name('bluck_delete');
           
        });
        /* ------------------------------------- Student Routes --------------------------------- */

        /* ------------------------------------- Role Routes --------------------------------- */
        Route::resource('roles', RoleController::class);
        Route::group(['prefix' => 'roles', 'as' => 'roles.'], function () {
            Route::get('data/datatables', [RoleController::class, 'datatable'])->name('datatable');
        });
        /* ------------------------------------- Role Routes --------------------------------- */

        /* ------------------------------------- Settings Routes --------------------------------- */
        Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
            Route::get('/', [SettingController::class , 'index'])->name('index');
            Route::post('update', [SettingController::class , 'update'])->name('update');
        });
        /* ------------------------------------- Settings Routes --------------------------------- */

        /* ------------------------------------- Orders Routes --------------------------------- */
        Route::resource('orders', OrderController::class);
        Route::group(['prefix' => 'orders', 'as' => 'orders.'], function () {
            Route::get('data/datatables', [OrderController::class, 'datatable'])->name('datatable');
        

            Route::get('{order_id}/invoice', [OrderController::class , 'invoiceDetails'])->name('invoice.details');            
            Route::post('add_invoice_reminder/{order_id}', [OrderController::class, 'addInvoiceReminder'])->name('add_invoice_reminder');
            Route::post('add_invoice_reminder', [OrderController::class, 'bulkInvoiceReminder'])->name('bulk_invoice_reminder');
            Route::post('bulk_destroy', [OrderController::class, 'bluckDestroy'])->name('bulk_destroy');
            Route::get('pdf/{order_id}/export', [OrderController::class , 'exportPdfInvoice'])->name('pdf.export_pdf_invoice');
            Route::post('add_invoice/{order_id}', [OrderController::class, 'addInvoice'])->name('add_invoice');
            Route::delete('delete_invoice/{invoice_id}', [OrderController::class, 'deleteInvoice'])->name('delete_invoice');


            Route::get('admin/orders/trash', [OrderController::class, 'viewTrash'])->name('trash');
            Route::get('trash/datatables', [OrderController::class, 'trashDatatable'])->name('trash.datatable');

            Route::put('{order}/restore', [OrderController::class, 'restore'])->name('restore');
            Route::delete('{order}/force-delete', [OrderController::class, 'forcedelete'])->name('forcedelete');
        });
        /* ------------------------------------- Orders Routes --------------------------------- */

        /* ------------------------------------- Subscription Routes --------------------------------- */
        Route::resource('subscriptions', SubscriptionController::class);
        Route::group(['prefix' => 'subscriptions', 'as' => 'subscriptions.'], function () {
            Route::get('data/datatables', [SubscriptionController::class , 'datatable'])->name('datatable');
            Route::post('activate/{id}', [SubscriptionController::class, 'activate'])->name('active');
        });
        /* ------------------------------------- Subscription Routes --------------------------------- */
        
        /* ------------------------------------- PaymentWay Routes --------------------------------- */
        Route::resource('payment_ways', PaymentWayController::class);
        Route::group(['prefix' => 'payment_ways', 'as' => 'payment_ways.'], function () {
            Route::get('data/datatables', [PaymentWayController::class , 'datatable'])->name('datatable');
            Route::post('activate/{id}', [PaymentWayController::class, 'activate'])->name('active');
        });
        /* ------------------------------------- PaymentWay Routes --------------------------------- */

        /* ------------------------------------- Review Routes --------------------------------- */
        Route::resource('reviews', ReviewController::class);
        Route::group(['prefix' => 'reviews', 'as' => 'reviews.'], function () {
            Route::get('data/datatables', [ReviewController::class , 'datatable'])->name('datatable');
            Route::post('activate/{id}', [ReviewController::class, 'activate'])->name('active');
        });
        /* ------------------------------------- Review Routes --------------------------------- */

        /* ------------------------------------- GuestQuestion Routes --------------------------------- */
        Route::resource('guest_questions', GuestQuestionController::class);
        Route::group(['prefix' => 'guest_questions', 'as' => 'guest_questions.'], function () {
            Route::get('data/datatables', [GuestQuestionController::class , 'datatable'])->name('datatable');
            Route::post('activate/{id}', [GuestQuestionController::class, 'activate'])->name('active');
        });
        /* ------------------------------------- GuestQuestion Routes --------------------------------- */

        /* ------------------------------------- University Routes --------------------------------- */
        Route::resource('universities', UniversityController::class);
        Route::group(['prefix' => 'universities', 'as' => 'universities.'], function () {
            Route::get('data/datatables', [UniversityController::class , 'datatable'])->name('datatable');
            Route::post('activate/{id}', [UniversityController::class, 'activate'])->name('active');
        });
        /* ------------------------------------- University Routes --------------------------------- */
        
        /* ------------------------------------- Page Routes --------------------------------- */
        Route::resource('pages', PageController::class);
        Route::group(['prefix' => 'pages', 'as' => 'pages.'], function () {
            Route::get('data/datatables', [PageController::class , 'datatable'])->name('datatable');
        });
        /* ------------------------------------- Page Routes --------------------------------- */

        Route::group(['prefix' => 'media', 'as' => 'media.'], function () {
            Route::post('media/store', [FileController::class , 'storeMedia'])->name('store');
            Route::post('media/{filename}/destroy', [FileController::class , 'destroyMedia'])->name('destroy');
        });

        /* ------------------------------------- Message Routes --------------------------------- */
        Route::resource('messages', MessageController::class);
        Route::group(['prefix' => 'messages', 'as' => 'messages.'], function () {
            Route::get('data/datatables', [MessageController::class , 'datatable'])->name('datatable');
            Route::get('data/get-students', [MessageController::class, 'getStudentsByCourse'])->name('get-students');
            Route::post('data/send-bulk', [MessageController::class, 'sendBulk'])->name('send-bulk');
            Route::get('messages/recipients', [MessageController::class, 'getRecipients'])->name('recipients');

        });
        /* ------------------------------------- Message Routes --------------------------------- */
        
    });
