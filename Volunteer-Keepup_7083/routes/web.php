<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\VolunteerHourController;
use Illuminate\Support\Facades\Route;

// Public volunteer self-application portal
Route::get('/apply', [PublicRegistrationController::class, 'create'])->name('apply.create');
Route::post('/apply', [PublicRegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('apply.store');
Route::get('/apply/submitted', [PublicRegistrationController::class, 'success'])->name('apply.success');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', fn () => redirect()->route('dashboard'))->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Volunteer directory, exports, bulk actions, printable roster & QR badge
    Route::get('/volunteers/export', [VolunteerController::class, 'export'])->name('volunteers.export');
    Route::get('/volunteers/print', [VolunteerController::class, 'print'])->name('volunteers.print');
    Route::post('/volunteers/bulk', [VolunteerController::class, 'bulk'])->name('volunteers.bulk');
    Route::get('/volunteers/{volunteer}/badge', [VolunteerController::class, 'badge'])->name('volunteers.badge');
    Route::resource('volunteers', VolunteerController::class);

    // Events & Shift Scheduling
    Route::resource('events', EventController::class);
    Route::post('/events/{event}/assign', [EventController::class, 'assign'])->name('events.assign');
    Route::patch('/events/{event}/assignments/{assignment}', [EventController::class, 'updateAssignment'])->name('events.assignments.update');
    Route::delete('/events/{event}/assignments/{assignment}', [EventController::class, 'unassign'])->name('events.assignments.destroy');

    // Service Hours & Attendance Tracking
    Route::get('/hours', [VolunteerHourController::class, 'index'])->name('hours.index');
    Route::post('/hours', [VolunteerHourController::class, 'store'])->name('hours.store');
    Route::delete('/hours/{hour}', [VolunteerHourController::class, 'destroy'])->name('hours.destroy');

    // Certifications & Compliance Documents
    Route::get('/certifications', [CertificationController::class, 'index'])->name('certifications.index');
    Route::post('/certifications', [CertificationController::class, 'store'])->name('certifications.store');
    Route::delete('/certifications/{certification}', [CertificationController::class, 'destroy'])->name('certifications.destroy');

    // Audit / Activity Log
    Route::get('/activities', [ActivityLogController::class, 'index'])->name('activities.index');

    // Super Admin Multi-Admin Management
    Route::middleware('super_admin')->group(function (): void {
        Route::resource('admin-users', AdminUserController::class)
            ->parameters(['admin-users' => 'adminUser'])
            ->only(['index', 'store', 'show', 'edit', 'update', 'destroy']);
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
