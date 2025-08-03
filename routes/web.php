<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DealController;
use App\Http\Controllers\UserDealController;
use App\Http\Controllers\PaymentHistoryController;
use App\Http\Controllers\Front\Auth\LoginController;
use App\Http\Controllers\Front\Auth\RegisterController;
use App\Http\Controllers\Front\Auth\OTPController;
use App\Http\Controllers\Front\Auth\ForgotPasswordController;
use App\Http\Controllers\Front\FrontUserController;
use App\Http\Controllers\Front\PaymentController;
use App\Http\Controllers\Front\MyDealController;
use App\Http\Controllers\Front\UserBlogController;
use App\Http\Controllers\CustomerManagementController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CompletedDealController;



use App\Exports\DealsExport;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', function () {
    return view('safurns-html.html.index');
});
Route::get('/user_deals', [UserDealController::class, 'view'])->name('user.deals');
Route::get('/invoice/{slug}/details', [UserDealController::class, 'show'])->name('invoice.details');

Route::prefix('front')->name('front.')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login.view');
    Route::post('login', [LoginController::class, 'login'])->name('login');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('register', [RegisterController::class, 'showRegisterForm'])->name('register.view');
    Route::post('register', [RegisterController::class, 'register'])->name('register');
    Route::get('/verify-otp', [OTPController::class, 'showOtpForm'])->name('verify_otp.form');
    Route::post('/verify-otp', [OTPController::class, 'verifyOtp'])->name('verify_otp.submit');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('forgot_password.form');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendOtp'])->name('forgot_password.send_otp');

    Route::get('verify-otp-forgot/{id}', [OTPController::class, 'showForgotOtpForm'])->name('forgot_password.verify_otp_forgot.form');
    Route::post('verify-otp-forgot/{id}', [OTPController::class, 'verifyForgotOtp'])->name('forgot_password.verify_otp.submit');

    Route::get('reset-password/{id}', [ForgotPasswordController::class, 'showResetForm'])->name('reset_password.form');
    Route::post('reset-password/{id}', [ForgotPasswordController::class, 'updatePassword'])->name('reset_password.update');

    Route::get('front/profile/edit/{id}', [FrontUserController::class, 'edit'])->name('profile.edit');
    Route::post('front/profile/update/{id}', [FrontUserController::class, 'update'])->name('profile.update');
    Route::get('profile/bank-details/{id}', [FrontUserController::class, 'editBankDetails'])->name('profile.bank.view');
    Route::post('profile/bank-details/{id}', [FrontUserController::class, 'updateBankDetails'])->name('profile.bank.update');
    Route::post('/check-email', [FrontUserController::class, 'checkEmail'])->name('email.check');

    Route::post('/make-payment', [PaymentController::class, 'store'])->name('make.payment');
    Route::get('/payment-history', [PaymentController::class, 'history'])->name('payment.history');

    Route::get('/my-deals', [MyDealController::class, 'index'])->name('my_deals');

    Route::get('/blogs', [UserBlogController::class, 'index'])->name('blogs.index');
    Route::get('/blog-details/{id}', [UserBlogController::class, 'show'])->name('user.blog.show');
});






Auth::routes();
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', function () {
        return view('jdmea-admin.dashboard');
    });
    Route::get('/deals', [DealController::class, 'deals_view'])->name('deals_view');
    Route::get('/deals/create', [DealController::class, 'create'])->name('deals.create');
    Route::post('/deals/store', [DealController::class, 'store'])->name('deals.store');
    Route::get('/deals/{id}/edit', [DealController::class, 'edit'])->name('deals.edit');
    Route::post('/deals/{id}/update', [DealController::class, 'update'])->name('deals.update');
    Route::get('/deals/{id}', [DealController::class, 'destroy'])->name('deals.destroy');
    ;
    Route::get('/deals-export', function (\Illuminate\Http\Request $request) {
        $filters = $request->only(['bill_number', 'bill_amount']);
        return Excel::download(new DealsExport($filters), 'deals.xlsx');
    })->name('deals.export');

    Route::get('/deals/{id}/view', [DealController::class, 'view'])->name('deals.view');
    Route::get('/payment-history', [PaymentHistoryController::class, 'index'])
        ->name('payment.history');

    Route::get('/customers', [CustomerManagementController::class, 'index'])->name('customers.index');
    Route::get('/customers/{id}/view', [CustomerManagementController::class, 'show'])->name('customers.view');
    Route::get('/customers/{id}/delete', [CustomerManagementController::class, 'delete'])->name('customers.delete');
    Route::get('/customers/{id}/toggle-block', [CustomerManagementController::class, 'toggleBlock'])->name('customers.toggleBlock');
    Route::get('/customers/export', [CustomerManagementController::class, 'export'])->name('customers.export');
    Route::post('/customers/import', [CustomerManagementController::class, 'import'])->name('customers.import');

    Route::get('blogs', [BlogController::class, 'index'])->name('blog.index');
    Route::get('blogs/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('blogs/store', [BlogController::class, 'store'])->name('blog.store');
    Route::get('blog/{id}/toggle-status', [BlogController::class, 'toggleStatus'])->name('blog.toggleStatus');
    Route::get('blogs/{id}/delete', [BlogController::class, 'destroy'])->name('blog.delete');
    Route::get('blog/{id}', [BlogController::class, 'show'])->name('blog.show');

    Route::get('manage-completed-deals', [CompletedDealController::class, 'index'])->name('deals.completed');
    Route::post('/admin/deals/mark-paid', [CompletedDealController::class, 'markPaid'])->name('admin.deals.markPaid');
    Route::get('/admin/deals/export-pdf/{deal}', [CompletedDealController::class, 'exportPdf'])->name('deals.exportPdf');
    Route::get('/admin/deals/completed/view/{id}', [CompletedDealController::class, 'view'])->name('deals.viewCompleted');


});
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
