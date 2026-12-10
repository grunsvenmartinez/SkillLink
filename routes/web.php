<?php

use App\Http\Controllers\AdviserReportController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\Student\SearchController;
use App\Http\Controllers\TutorAvailabilityController;
use App\Http\Controllers\TutorBookingRequestController;
use App\Http\Controllers\TutorProfileController;
use App\Http\Controllers\TutorSessionController;
use App\Http\Controllers\TutorSubjectController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Every protected route carries the auth middleware, and role-specific areas
| carry the role middleware so access is enforced on the server.
|
*/

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chats. Both roles share them; the controller checks the booking request.
    Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{bookingRequest}', [ChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{bookingRequest}', [ChatController::class, 'store'])->name('chats.store');
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');
    Route::get('/tutors/{tutor}', [SearchController::class, 'showTutor'])->name('tutors.show');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

    Route::get('/badges', [BadgeController::class, 'index'])->name('badges.index');

    Route::post('/sessions/{session}/rating', [RatingController::class, 'store'])->name('ratings.store');
});

Route::middleware(['auth', 'role:tutor'])->prefix('tutor')->name('tutor.')->group(function () {
    Route::get('/dashboard', [TutorProfileController::class, 'dashboard'])->name('dashboard');

    Route::get('/profile', [TutorProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [TutorProfileController::class, 'update'])->name('profile.update');

    Route::get('/subjects', [TutorSubjectController::class, 'index'])->name('subjects.index');
    Route::post('/subjects', [TutorSubjectController::class, 'store'])->name('subjects.store');
    Route::delete('/subjects/{subject}', [TutorSubjectController::class, 'destroy'])->name('subjects.destroy');

    Route::get('/availability', [TutorAvailabilityController::class, 'index'])->name('availability.index');
    Route::post('/availability', [TutorAvailabilityController::class, 'store'])->name('availability.store');
    Route::delete('/availability/{availabilitySlot}', [TutorAvailabilityController::class, 'destroy'])->name('availability.destroy');

    Route::get('/requests', [TutorBookingRequestController::class, 'index'])->name('requests.index');
    Route::post('/requests/{bookingRequest}/accept', [TutorBookingRequestController::class, 'accept'])->name('requests.accept');
    Route::post('/requests/{bookingRequest}/decline', [TutorBookingRequestController::class, 'decline'])->name('requests.decline');

    Route::get('/sessions', [TutorSessionController::class, 'index'])->name('sessions.index');
    Route::post('/sessions/{session}/complete', [TutorSessionController::class, 'complete'])->name('sessions.complete');
});

Route::middleware(['auth', 'role:adviser'])->prefix('adviser')->name('adviser.')->group(function () {
    Route::get('/report', AdviserReportController::class)->name('report');
    Route::get('/dashboard', fn () => redirect()->route('adviser.report'))->name('dashboard');
});

require __DIR__.'/auth.php';
