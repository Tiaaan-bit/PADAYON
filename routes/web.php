<?php

use App\Http\Controllers\Admin\AboutPageSettingController;
use App\Http\Controllers\Admin\AdminAddonsController;
use App\Http\Controllers\Admin\AdminAppointmentsController;
use App\Http\Controllers\Admin\AdminAuditLogController;
use App\Http\Controllers\Admin\AdminCalendarController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminQuickBookController;
use App\Http\Controllers\Admin\AdminReportsController;
use App\Http\Controllers\Admin\AdminServicesController;
use App\Http\Controllers\Admin\AdminTherapistAppointmentsController;
use App\Http\Controllers\Admin\AdminTherapistController;
use App\Http\Controllers\Admin\AdminTherapistWeeklyAssignmentController;
use App\Http\Controllers\Admin\AdminTransactionsController;
use App\Http\Controllers\Admin\AdminUsersController;
use App\Http\Controllers\Admin\HomeSliderImageController;
use App\Http\Controllers\Admin\ImagePostController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\WalkInRegistrationController;
use App\Http\Controllers\HomePage\PageController;
use App\Http\Controllers\Payment\PayMongoWebhookController;
use App\Http\Controllers\Staff\StaffAppointmentsController;
use App\Http\Controllers\Staff\StaffCalendarController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Staff\StaffProfileController;
use App\Http\Controllers\Staff\StaffQuickBookController;
use App\Http\Controllers\Staff\StaffTherapistController;
use App\Http\Controllers\Staff\StaffTransactionsController;
use App\Http\Controllers\Therapist\TherapistAiController;
use App\Http\Controllers\Therapist\TherapistAppointmentController;
use App\Http\Controllers\User\CustomerAiController;
use App\Http\Controllers\User\MyAppointmentController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\PaymentHistoryController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\TherapistsController;
use App\Http\Controllers\User\UserAppointmentController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserSearchController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schedule;


Schedule::command('appointments:send-reminders')->everyMinute()->timezone('Asia/Manila')->withoutOverlapping();

Schedule::command('appointments:expire-pending-payments')->everyMinute()->timezone('Asia/Manila')->withoutOverlapping();

Route::view('/privacy-policy', 'policies.privacy-policy')->name('privacy-policy');

Route::view('/terms-and-conditions', 'policies.terms-and-conditions')->name('terms-and-conditions');

// ── Redirect root ─────────────────────────────────────────────────────────────
Route::get('/', [PageController::class, 'showHomePage'])->name('home.showHomePage');
Route::get('/about', [PageController::class, 'showAboutPage'])->name('home.showAboutPage');
Route::get('/contacts', [PageController::class, 'showContactPage'])->name('home.showContactPage');
Route::get('/services', [PageController::class, 'showServicesPage'])->name('home.showServicesPage');

// ── Guest routes ──────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login')->name('login.store');

    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/register/walk-in/{token}', [WalkInRegistrationController::class, 'create'])->name('walk-in.register');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendLink'])->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// ── Email verification (auth, any role) ───────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verify/code', [EmailVerificationController::class, 'verifyCode'])->name('verification.verify-code');
    Route::post('/email/verify/resend-code', [EmailVerificationController::class, 'resend'])->name('verification.resend-code');
});

// ── User routes (auth.user middleware = verified users only) ──────────────────
Route::middleware('auth.user')->prefix('user')->name('user.')->group(function () {
    //---User Dashboard---//
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    //---User Appointment---//
    Route::get('/appointment', [UserAppointmentController::class, 'index'])->name('appointment');
    Route::get('/appointments/create', [UserAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments/store', [UserAppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/available-slots', [UserAppointmentController::class, 'availableSlots'])->name('appointments.availableSlots');
    Route::get('/appointments/available-therapists', [UserAppointmentController::class, 'availableTherapists'])->name('appointments.availableTherapists');
    Route::get('/appointments/{appointment}/payment/success', [UserAppointmentController::class, 'paymentSuccess'])->name('appointments.payment.success');
    Route::get('/appointments/{appointment}/payment/cancel', [UserAppointmentController::class, 'paymentCancel'])->name('appointments.payment.cancel');
    Route::post('/appointments/{appointment}/pay-again', [UserAppointmentController::class, 'payAgain'])->name('appointments.payment.retry');

    //---User MyAppointment---//
    Route::get('/my-appointments', [MyAppointmentController::class, 'index'])->name('my-appointments');
    Route::put('/my-appointments/{appointment}/cancel', [MyAppointmentController::class, 'cancel'])->name('my-appointments.cancel');
    Route::get('/my-appointments/{appointment}/reschedule', [MyAppointmentController::class, 'showReschedule'])->name('appointments.reschedule');
    Route::get('/my-appointments/{appointment}/reschedule/slots', [MyAppointmentController::class, 'availableRescheduleSlots'])->name('appointments.reschedule.slots');
    Route::get('/appointments/{appointment}/available-reschedule-therapists', [MyAppointmentController::class, 'availableRescheduleTherapists'])->name('appointments.availableRescheduleTherapists');
    Route::put('/my-appointments/{appointment}/reschedule', [MyAppointmentController::class, 'reschedule'])->name('appointments.reschedule.update');
    Route::get('/my-appointments/{appointment}/therapist-change/therapists', [MyAppointmentController::class, 'availableTherapistChangeTherapists'])->name('appointments.therapist-change.therapists');
    Route::post('/my-appointments/{appointment}/therapist-change/confirm', [MyAppointmentController::class, 'confirmTherapistChange'])->name('appointments.therapist-change.confirm');

    //---User Payment History---//
    Route::get('/payment-history', [PaymentHistoryController::class, 'index'])->name('payment-history');

    //---User Notifications---//
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/delete-all', [NotificationController::class, 'destroyAll'])->name('notifications.destroyAll');

    //---User Therapist---//
    Route::get('/therapists', [TherapistsController::class, 'index'])->name('therapists.index');
    Route::post('/therapists/{therapist}/appointments/{appointment}/feedback', [TherapistsController::class, 'storeFeedback'])->name('therapists.feedback');

    //---User Profile---//
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::view('/help', 'user.help')->name('help');

    Route::get('/search', [UserSearchController::class, 'index'])->name('search');

    Route::get('/ai-assistant', [CustomerAiController::class, 'index'])->name('ai.index');
    Route::post('/ai-assistant/chat', [CustomerAiController::class, 'chat'])->middleware('throttle:20,1')->name('ai.chat');
    Route::post('/ai/new-conversation', [CustomerAiController::class, 'newConversation',])->name('ai.new-conversation');
    Route::delete('/ai/clear-conversation', [CustomerAiController::class, 'clearConversation',])->name('ai.clear-conversation');
    Route::post('/ai/speech', [CustomerAiController::class, 'speech'])->middleware('throttle:20,1')->name('ai.speech');
});

Route::post('/webhooks/paymongo', [PayMongoWebhookController::class, 'handle'])->name('webhooks.paymongo');

// ── Admin routes (auth.admin middleware = admins only) ────────────────────────
Route::middleware('auth.admin')->prefix('admin')->name('admin.')->group(function () {
    //---Admin Dashboard Controller---//
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');

    //---Admin Post Controller---//
    Route::get('/posts', [PostController::class, 'posts'])->name('posts');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/image-posts', [ImagePostController::class, 'store'])->name('image-posts.store');
    Route::put('/image-posts/{imagePost}', [ImagePostController::class, 'update'])->name('image-posts.update');
    Route::delete('/image-posts/{imagePost}', [ImagePostController::class, 'destroy'])->name('image-posts.destroy');

    //---Admin User Controller---//
    Route::get('/users', [AdminUsersController::class, 'users'])->name('users');
    Route::patch('/users/{user}/status', [AdminUsersController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::patch('/users/{user}/archive', [AdminUsersController::class, 'archive'])->name('users.archive');
    Route::get('/users/archived', [AdminUsersController::class, 'archived'])->name('users.archived');
    Route::patch('/users/{id}/restore', [AdminUsersController::class, 'restore'])->name('users.restore');
    Route::get('/users/{user}/appointments', [AdminUsersController::class, 'appointments'])->name('users.appointments');
    Route::get('/users/{user}/edit', [AdminUsersController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUsersController::class, 'update'])->name('users.update');

    //---Admin Services Controller---//
    Route::get('/services', [AdminServicesController::class, 'services'])->name('services');
    Route::post('/services', [AdminServicesController::class, 'store'])->name('store');
    Route::get('/services/{service}/edit', [AdminServicesController::class, 'edit'])->name('edit');
    Route::put('/services/{service}', [AdminServicesController::class, 'update'])->name('update');
    Route::delete('/services/{service}', [AdminServicesController::class, 'destroy'])->name('destroy');

    //---Admin Add-Ons Controller---//
    Route::get('/addons', [AdminAddonsController::class, 'addons'])->name('addons');
    Route::post('/addons', [AdminAddonsController::class, 'store'])->name('addons.store');
    Route::get('/addons/{addOn}/edit', [AdminAddonsController::class, 'edit'])->name('addons.edit');
    Route::put('/addons/{addOn}', [AdminAddonsController::class, 'update'])->name('addons.update');
    Route::delete('/addons/{addOn}', [AdminAddonsController::class, 'destroy'])->name('addons.destroy');

    //---Admin Therapist Controller---//
    Route::get('/therapists', [AdminTherapistController::class, 'index'])->name('therapists');
    Route::post('/therapists', [AdminTherapistController::class, 'store'])->name('therapist.store');
    Route::put('/therapists/{therapist}', [AdminTherapistController::class, 'update'])->name('therapist.update');
    Route::delete('/therapists/{therapist}', [AdminTherapistController::class, 'destroy'])->name('therapist.destroy');
    Route::get('/therapists/{therapist}/feedback', [AdminTherapistController::class, 'feedback'])->name('therapist.feedback');
    Route::get('/therapists/{therapist}/bookings', [AdminTherapistController::class, 'bookings',])->name('therapist.bookings');

    // Therapist Weekly Assignments
    Route::get('/therapist-weekly-assignments', [AdminTherapistWeeklyAssignmentController::class, 'index'])->name('therapist-weekly-assignments.index');
    Route::put('/therapist-weekly-assignments', [AdminTherapistWeeklyAssignmentController::class, 'update'])->name('therapist-weekly-assignments.update');

    //---Admin Appointment Controller---//
    Route::get('/appointments', [AdminAppointmentsController::class, 'index'])->name('appointments');
    Route::get('/appointments/archived', [AdminAppointmentsController::class, 'archived'])->name('appointments.archived');
    Route::patch('/appointments/{appointment}/archive', [AdminAppointmentsController::class, 'archive'])->name('appointments.archive');
    Route::patch('/appointments/{appointment}/restore', [AdminAppointmentsController::class, 'restore'])->name('appointments.restore');
    Route::put('/appointments/{appointment}/status', [AdminAppointmentsController::class, 'updateStatus'])->name('appointments.updateStatus');
    Route::put('/appointments/{appointment}/cancel', [AdminAppointmentsController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/therapist-change-request', [AdminAppointmentsController::class, 'requestTherapistChange'])->name('appointments.therapist-change.request');


    Route::get('/therapist-appointments', [AdminTherapistAppointmentsController::class, 'index'])->name('therapistappointments');

    //---Admin Transaction Controller---//
    Route::get('/transactions', [AdminTransactionsController::class, 'transactions'])->name('transactions');
    Route::post('/transactions/{appointment}/mark-paid', [AdminTransactionsController::class, 'markAsPaid'])->name('transactions.mark-paid');

    //---Admin Reports Controller---//
    Route::get('/reports', [AdminReportsController::class, 'reports'])->name('reports');
    Route::get('/reports/export/excel', [AdminReportsController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/export/pdf', [AdminReportsController::class, 'exportPdf'])->name('reports.export.pdf');

    //---Admin Quick Book Controller---//
    Route::get('/quick-book', [AdminQuickBookController::class, 'index'])->name('quick-book');
    Route::post('/quick-book', [AdminQuickBookController::class, 'store'])->name('quick-book.store');
    Route::get('/quick-book/available-slots', [AdminQuickBookController::class, 'availableSlots'])->name('quick-book.available-slots');
    Route::get('/quick-book/available-therapists', [AdminQuickBookController::class, 'availableTherapists'])->name('quick-book.available-therapists');


    Route::get('/calendar', [AdminCalendarController::class, 'index'])->name('calendar');
    Route::get('/calendar/events', [AdminCalendarController::class, 'events'])->name('calendar.events');

    Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');


    Route::get('/website-settings', [WebsiteSettingController::class, 'edit'])->name('website-settings.edit');
    Route::put('/website-settings', [WebsiteSettingController::class, 'update'])->name('website-settings.update');

    Route::get('/home-slider', [HomeSliderImageController::class, 'index'])->name('home-slider.index');
    Route::put('/home-slider/{slot}', [HomeSliderImageController::class, 'update'])->whereNumber('slot')->name('home-slider.update');
    Route::delete('/home-slider/{slot}', [HomeSliderImageController::class, 'destroy'])->whereNumber('slot')->name('home-slider.destroy');
    Route::put('/home-slider/section/{sectionKey}', [HomeSliderImageController::class, 'updateSection'])->name('home-slider.section.update');

    Route::get('/admin/about-settings', [AboutPageSettingController::class, 'edit'])->name('about-settings.edit');
    Route::put('/admin/about-settings', [AboutPageSettingController::class, 'update'])->name('about-settings.update');

    Route::post('/website-settings/close-bookings-today', [WebsiteSettingController::class, 'closeBookingsToday'])->name('website-settings.close-bookings-today');
    Route::post('/website-settings/reopen-bookings-today', [WebsiteSettingController::class, 'reopenBookingsToday'])->name('website-settings.reopen-bookings-today');

    Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('audit-logs');
});

Route::middleware('auth.therapist')->prefix('therapist')->name('therapist.')->group(function () {
    Route::get('/ai-assistant', [TherapistAiController::class, 'index'])->name('ai.index');
    Route::post('/ai-assistant/chat', [TherapistAiController::class, 'chat'])->middleware('throttle:20,1')->name('ai.chat');
    Route::get('/appointments', [TherapistAppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/ai-assistant/speak', [TherapistAiController::class, 'speak'])->middleware('throttle:10,1')->name('ai.speak');
});

Route::middleware(['auth.staff'])->prefix('staff')->name('staff.')->group(function () {

    Route::get('/dashboard', [StaffDashboardController::class, 'dashboard'])->name('dashboard');

    //---Staff Quick Book Controller---//
    Route::get('/quick-book', [StaffQuickBookController::class, 'index'])->name('quick-book');
    Route::post('/quick-book', [StaffQuickBookController::class, 'store'])->name('quick-book.store');
    Route::get('/quick-book/available-slots', [StaffQuickBookController::class, 'availableSlots'])->name('quick-book.available-slots');
    Route::get('/quick-book/available-therapists', [StaffQuickBookController::class, 'availableTherapists'])->name('quick-book.available-therapists');

    Route::get('/appointments', [StaffAppointmentsController::class, 'index'])->name('appointments');
    Route::put('/appointments/{appointment}/status', [StaffAppointmentsController::class, 'updateStatus'])->name('appointments.updateStatus');
    Route::put('/appointments/{appointment}/cancel', [StaffAppointmentsController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/therapist-change-request', [StaffAppointmentsController::class, 'requestTherapistChange'])->name('appointments.therapist-change.request');

    Route::get('/transactions', [StaffTransactionsController::class, 'transactions'])->name('transactions');
    Route::post('/transactions/{appointment}/mark-paid', [StaffTransactionsController::class, 'markAsPaid'])->name('transactions.mark-paid');

    Route::get('/therapists', [StaffTherapistController::class, 'index'])->name('therapists');
    Route::put('/therapists/{therapist}', [StaffTherapistController::class, 'update'])->name('therapist.update');

    Route::get('/calendar', [StaffCalendarController::class, 'index'])->name('calendar');
    Route::get('/calendar/events', [StaffCalendarController::class, 'events'])->name('calendar.events');

    Route::get('/profile', [StaffProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [StaffProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [StaffProfileController::class, 'updatePassword'])->name('profile.password');
});

// ── Logout ────────────────────────────────────────────────────────────────────
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
