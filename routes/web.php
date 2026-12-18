<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SavedJobController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\AdminJobController;
use App\Http\Controllers\AdminUnblockRequestController;
use App\Http\Controllers\UnblockRequestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminReportController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Static Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/features', [PageController::class, 'features'])->name('features');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'storeContact'])->name('contact.store');

// Job Board (Browsing)
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{id}', [JobController::class, 'show'])->name('jobs.show')
                                                        ->whereNumber('id');

Route::middleware('guest')->group(function () {
    // Login
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'authenticate');
    });

    // Register
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'showRegistrationForm')->name('register');
        Route::post('/register', 'register');
    });

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {

    // Unblock Requests
    Route::get('/unblock', [UnblockRequestController::class, 'create'])->name('unblock.create');
    Route::post('/unblock', [UnblockRequestController::class, 'store'])->name('unblock.store');

    // Logout
    Route::get('/logout', [LogoutController::class, 'logout'])->name('logout');
    Route::post('/logout', [LogoutController::class, 'logout']);

    // 1. PROFILE MANAGEMENT
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile/edit', 'edit')->name('profile.edit');
        Route::post('/profile/edit', 'update')->name('profile.update');
        Route::post('/profile/cv', 'updateCv')->name('profile.cv.update');
        Route::post('/profile/picture', 'updatePicture')->name('profile.picture.update');
        Route::get('/profile/delete', 'confirmDelete')->name('profile.delete.confirm');
        Route::delete('/profile/delete', 'deleteAccount')->name('profile.delete');
        Route::get('/profile/{id}', 'show')->name('profile.show')->whereNumber('id');
    });

    // 2. RESUME COMPONENTS
    Route::controller(ExperienceController::class)->group(function () {
        Route::post('/profile/experience', 'store')->name('experience.store');
        Route::put('/profile/experience/{id}', 'update')->name('experience.update');
        Route::delete('/profile/experience/{id}', 'destroy')->name('experience.destroy');
    });

    Route::controller(EducationController::class)->group(function () {
        Route::post('/profile/education', 'store')->name('education.store');
        Route::put('/profile/education/{id}', 'update')->name('education.update');
        Route::delete('/profile/education/{id}', 'destroy')->name('education.destroy');
    });

    Route::controller(SkillController::class)->group(function () {
        Route::post('/profile/skills', 'store')->name('skills.store');
        Route::delete('/profile/skills/{id}', 'destroy')->name('skills.destroy');
    });

    // 3. JOB MANAGEMENT (Employer Only)
    Route::controller(JobController::class)->group(function () {
        Route::get('/jobs/create', 'create')->name('jobs.create');
        Route::post('/jobs', 'store')->name('jobs.store');
        Route::get('/jobs/{id}/edit', 'edit')->name('jobs.edit');
        Route::put('/jobs/{id}', 'update')->name('jobs.update');
        Route::delete('/jobs/{id}', 'destroy')->name('jobs.destroy');
        Route::post('/jobs/{id}/close', 'close')->name('jobs.close');
    });

    // 4. APPLICATIONS MANAGEMENT
    Route::controller(ApplicationController::class)->group(function () {
        // --- For Job Seekers ---
        Route::get('/jobs/{id}/apply', 'create')->name('applications.create');
        Route::post('/jobs/{id}/apply', 'store')->name('applications.store');

        // Manage Applications
        Route::get('/my-applications', 'index')->name('applications.index');
        Route::get('/applications/{id}', 'show')->name('applications.show');

        // Withdraw
        Route::get('/applications/{id}/withdraw', 'confirmWithdraw')->name('applications.withdraw-form');
        Route::post('/applications/{id}/withdraw', 'withdraw')->name('applications.withdraw');
        Route::delete('/applications/{id}', 'destroy')->name('applications.destroy');

        // --- NEW: For Employers (Applicants Dashboard) ---
        Route::get('/jobs/{id}/applicants', 'applicants')->name('jobs.applicants');
        Route::patch('/applications/{id}/status', 'updateStatus')->name('applications.updateStatus');
    });

    // 5. ADMIN ROUTES
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{id}/block', [AdminUserController::class, 'block'])->name('users.block');
        Route::post('/users/{id}/unblock', [AdminUserController::class, 'unblock'])->name('users.unblock');
        Route::get('/postings', [AdminJobController::class, 'index'])->name('postings.index');
        Route::post('/postings/{id}/approve', [AdminJobController::class, 'approve'])->name('postings.approve');
        Route::post('/postings/{id}/reject', [AdminJobController::class, 'reject'])->name('postings.reject');
        Route::delete('/postings/{id}', [AdminJobController::class, 'destroy'])->name('postings.destroy');
        Route::get('/unblock-requests', [AdminUnblockRequestController::class, 'index'])->name('admin.unblock.index');
        Route::get('/unblock-requests/{id}', [AdminUnblockRequestController::class, 'show'])->name('admin.unblock.show');
        Route::post('/unblock-requests/{id}/approve', [AdminUnblockRequestController::class, 'approve'])->name('admin.unblock.approve');
        Route::post('/unblock-requests/{id}/reject', [AdminUnblockRequestController::class, 'reject'])->name('admin.unblock.reject');
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{id}', [AdminReportController::class, 'show'])->name('reports.show');
        Route::post('/reports/{id}/update-status', [AdminReportController::class, 'updateStatus'])->name('reports.updateStatus');
        Route::delete('/reports/{id}/delete-content', [AdminReportController::class, 'deleteContent'])->name('reports.deleteContent');
    });

    // 6. NOTIFICATION ROUTES
    Route::get('/api/notifications/count', [NotificationController::class, 'getUnreadCount'])->name('notifications.count');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::delete('/notifications/clear-read', [NotificationController::class, 'clearAllRead'])->name('notifications.clear');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/{id}/mark-read', [NotificationController::class, 'markReadAndStay'])->name('notifications.mark_read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // 7. SAVED JOBS
    Route::controller(SavedJobController::class)->group(function () {
        Route::get('/my-saved-jobs', 'index')->name('saved-jobs.index');
        Route::post('/jobs/{id}/save', 'store')->name('saved-jobs.store');
        Route::delete('/jobs/{id}/unsave', 'destroy')->name('saved-jobs.destroy');
    });

    // Reports
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store')->middleware('auth');

});
