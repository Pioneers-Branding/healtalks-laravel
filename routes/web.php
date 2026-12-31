<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\HoursController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\NoteController;
use App\Http\Controllers\Admin\OverviewController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuardianConsentController;
use App\Http\Controllers\OldUrlController;
use App\Http\Middleware\PrivatePage;
use Illuminate\Support\Facades\Route;

/* Website pages: resources/views/pages/<name>.blade.php */
Route::view('/', 'pages.home')->name('home');
foreach ([
    'about', 'book', 'contact', 'corporate-inquiry', 'faqs', 'fees', 'first-session', 'founder', 'join',
    'online-therapy', 'privacy', 'privacy-policy', 'refund-policy', 'resources', 'services', 'terms', 'therapists', 'what-we-help-with',
] as $page) {
    Route::view('/'.$page, 'pages.'.$page)->name($page);
}
Route::get('/therapists/{slug}', fn (string $slug) => view()->exists("pages.therapist.$slug") ? view("pages.therapist.$slug") : abort(404))
    ->where('slug', '[a-z-]+')->name('therapist');

/* The client's own booking page, opened with the private link from their email */
Route::middleware(PrivatePage::class)->controller(BookingController::class)->prefix('booking/{order:token}')->name('booking.')->group(function () {
    Route::get('/', 'show')->name('show');
    Route::get('/thank-you', 'thankYou')->name('thank-you');
    Route::post('/schedule', 'schedule')->name('schedule');
    Route::post('/cancel', 'cancel')->name('cancel');
    Route::post('/refund', 'refund')->name('refund');
});

/* Consent form for the guardian of a client aged 14-17, opened with the private link from their email */
Route::middleware([PrivatePage::class, 'throttle:30,1'])->controller(GuardianConsentController::class)->prefix('consent/{order:guardian_token}')->name('consent.')->group(function () {
    Route::get('/', 'show')->name('show');
    Route::post('/', 'store')->name('store');
});

/* Staff dashboard */
Route::middleware(PrivatePage::class)->prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'show'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    });

    // auth.session: changing a password signs out every other session
    Route::middleware(['auth', 'auth.session'])->name('admin.')->group(function () {
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
        Route::get('/', OverviewController::class)->name('overview');
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments');
        Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
        Route::get('/clients', [ClientController::class, 'index'])->name('clients');
        Route::get('/clients/{order}', [ClientController::class, 'show'])->whereNumber('order')->name('client');
        Route::get('/clients/{order}/notes', [ClientController::class, 'notes'])->whereNumber('order')->name('client.notes');
        Route::get('/appointments/{appointment}/notes', [NoteController::class, 'edit'])->name('notes.edit');
        Route::put('/appointments/{appointment}/notes', [NoteController::class, 'update'])->name('notes.update');
        Route::get('/hours/{slug?}', [HoursController::class, 'index'])->name('hours');
        Route::put('/hours/{slug}', [HoursController::class, 'update'])->name('hours.update');
        Route::post('/hours/{slug}/leave', [HoursController::class, 'storeLeave'])->name('leave.store');
        Route::delete('/hours/{slug}/leave/{timeOff}', [HoursController::class, 'destroyLeave'])->name('leave.destroy');
        Route::get('/account', [AccountController::class, 'show'])->name('account');
        Route::put('/account', [AccountController::class, 'update'])->name('account.update');

        Route::middleware('can:admin')->group(function () {
            Route::get('/payments', [PaymentController::class, 'index'])->name('payments');
            Route::get('/payments/export', [PaymentController::class, 'export'])->name('payments.export');
            Route::put('/payments/{order}', [PaymentController::class, 'update'])->name('payments.update');
            Route::get('/team', [TeamController::class, 'index'])->name('team');
            Route::post('/team', [TeamController::class, 'store'])->name('team.store');
            Route::put('/team/{user}', [TeamController::class, 'update'])->name('team.update');
            Route::delete('/team/{user}', [TeamController::class, 'destroy'])->name('team.destroy');
        });
    });
});

/* Addresses from before the move to Laravel (fees.html, fees.php ...) */
Route::get('/{path}', OldUrlController::class)->where('path', '[A-Za-z0-9/_-]+\.(html|php)');
