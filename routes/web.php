<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AccountSettingsController;

/*
|--------------------------------------------------------------------------
| ROOT REDIRECT (ROLE-BASED)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| USER / EMPLOYEE AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Applicants CRUD
    Route::resource('applicants', ApplicantController::class);

    // Evaluation
    Route::get('evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');

    Route::prefix('applicants/{applicant}')->name('evaluations.')->group(function () {
        Route::get('evaluate', [EvaluationController::class, 'create'])->name('create');
        Route::post('evaluate', [EvaluationController::class, 'store'])->name('store');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'rankings'])->name('index');
        Route::get('/export/csv', [ReportController::class, 'exportCsv'])->name('export.csv');
        Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel', [ReportController::class, 'exportExcel'])->name('export.excel');
    });

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update'); // Update profile info
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update'); // Update password
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy'); // Delete account
    });

    // Account Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/account', function () {
            return view('settings.account');
        })->name('account');

        // Preferences Settings
        Route::get('/preferences', function () {
            return view('settings.preferences');
        })->name('preferences');

        // Two-Factor Authentication
        Route::post('/settings/2fa', [AccountSettingsController::class, 'updateTwoFactor'])->name('2fa');

        // Notifications Settings
        Route::post('/notifications', [AccountSettingsController::class, 'updateNotifications'])->name('notifications');

        // Privacy Settings
        Route::post('/privacy', [AccountSettingsController::class, 'updatePrivacy'])->name('privacy');

        // Theme Settings
        Route::post('/theme', [AccountSettingsController::class, 'updateTheme'])->name('theme');

        // Update Preferences
        Route::post('/preferences', [AccountSettingsController::class, 'updatePreferences'])->name('preferences.update');

        // Security Settings
        Route::post('/security', [AccountSettingsController::class, 'updateSecurity'])->name('security');

        // Activity Logs
        Route::get('/activity-logs', [AccountSettingsController::class, 'viewActivityLogs'])->name('activity_logs');

        // Delete Account Route
        Route::delete('/account/delete', [AccountSettingsController::class, 'deleteAccount'])->name('deleteAccount');
    });

});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Authentication
    Route::get('login', [AdminController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminController::class, 'login']);
    Route::post('logout', [AdminController::class, 'logout'])->name('logout');

    // Redirect /admin → dashboard
    Route::get('/', fn() => redirect()->route('admin.dashboard'))->name('home');

    Route::middleware(['auth:admin'])->group(function () {

        // Dashboard
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Admin Profile
        Route::get('profile', [AdminController::class, 'profile'])->name('profile');
        Route::patch('profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');
        Route::post('profile/password', [AdminController::class, 'updatePassword'])->name('profile.password');

        /*
        |--------------------------------------------------------------------------
        | USER MANAGEMENT (Employees / HR / Admin)
        |--------------------------------------------------------------------------
        */
        Route::prefix('users')->group(function () {
            Route::get('/', [AdminController::class, 'getUsers'])->name('users.index'); // For AJAX refresh
            Route::post('add', [AdminController::class, 'addUser'])->name('users.add');
            Route::delete('{id}/remove', [AdminController::class, 'removeUser'])->name('users.remove');
            Route::post('{id}/assign-role', [AdminController::class, 'assignRole'])->name('users.assign-role');
        });

        /*
        |--------------------------------------------------------------------------
        | APPLICANT APPROVAL (Pending Applicants)
        |--------------------------------------------------------------------------
        */
        Route::prefix('applicants')->group(function () {
            Route::post('{id}/approve', [AdminController::class, 'approveApplicant'])->name('applicants.approve');
            Route::post('{id}/reject', [AdminController::class, 'rejectApplicant'])->name('applicants.reject');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/account', function () {
                return view('settings.account');
            })->name('account');
        });

    });

});
