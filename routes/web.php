<?php

use App\Http\Controllers\Admin\AiIntegrationController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmailSettingController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MentorController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\SectionItemController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VentureController as AdminVentureController;
use App\Http\Controllers\Admin\InvestorController as AdminInvestorController;
use App\Http\Controllers\Admin\CohortController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Portal\DashboardController as PortalDashboardController;
use App\Http\Controllers\Portal\LoginController as PortalLoginController;
use App\Http\Controllers\Portal\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend
|--------------------------------------------------------------------------
| Every page (home, about, programs, impact, contact...) is a database
| row rendered through the single PageController — 100% content-managed.
*/
Route::get('/', [PageController::class, 'show'])->name('home');
Route::post('/contact', [PageController::class, 'storeContactMessage'])->name('contact.store');
Route::get('/company-profile.pdf', [\App\Http\Controllers\Admin\ExportController::class, 'companyProfilePdf'])->name('company-profile.pdf');

/*
|--------------------------------------------------------------------------
| Portal: Venture / Investor & Donor signup, login, dashboard
|--------------------------------------------------------------------------
*/
Route::get('register', [RegisterController::class, 'choose'])->name('portal.register.choose');
Route::get('register/venture', [RegisterController::class, 'showVentureForm'])->name('portal.register.venture');
Route::post('register/venture', [RegisterController::class, 'registerVenture'])->name('portal.register.venture.store');
Route::get('register/investor', [RegisterController::class, 'showInvestorForm'])->name('portal.register.investor');
Route::post('register/investor', [RegisterController::class, 'registerInvestor'])->name('portal.register.investor.store');

Route::get('login', [PortalLoginController::class, 'showLogin'])->name('portal.login');
Route::post('login', [PortalLoginController::class, 'login'])->name('portal.login.attempt');
Route::post('logout', [PortalLoginController::class, 'logout'])->name('portal.logout');

Route::middleware(['auth', 'role:venture,investor,mentor'])->group(function () {
    Route::get('dashboard', [PortalDashboardController::class, 'index'])->name('portal.dashboard');
    Route::put('dashboard/venture', [PortalDashboardController::class, 'updateVenture'])->name('portal.dashboard.venture.update');
    Route::put('dashboard/investor', [PortalDashboardController::class, 'updateInvestor'])->name('portal.dashboard.investor.update');
    Route::post('dashboard/mentor/activities', [PortalDashboardController::class, 'storeMentorActivity'])->name('portal.dashboard.mentor.activities.store');
});

/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('pages', AdminPageController::class)->except(['show']);

        Route::get('pages/{page}/sections', [SectionController::class, 'index'])->name('pages.sections.index');
        Route::post('pages/{page}/sections', [SectionController::class, 'store'])->name('pages.sections.store');
        Route::put('pages/{page}/sections/{section}', [SectionController::class, 'update'])->name('pages.sections.update');
        Route::delete('pages/{page}/sections/{section}', [SectionController::class, 'destroy'])->name('pages.sections.destroy');

        Route::get('sections/{section}/items', [SectionItemController::class, 'index'])->name('sections.items.index');
        Route::post('sections/{section}/items', [SectionItemController::class, 'store'])->name('sections.items.store');
        Route::put('sections/{section}/items/{item}', [SectionItemController::class, 'update'])->name('sections.items.update');
        Route::delete('sections/{section}/items/{item}', [SectionItemController::class, 'destroy'])->name('sections.items.destroy');

        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/export', [ExportController::class, 'messagesExcel'])->name('messages.export');
        Route::post('messages/{message}/read', [MessageController::class, 'markRead'])->name('messages.read');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('pages/{page}/pdf', [ExportController::class, 'pagePdf'])->name('pages.pdf');
        Route::get('company-profile/pdf', [ExportController::class, 'companyProfilePdf'])->name('export.company-profile');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::put('settings/password', [SettingController::class, 'updatePassword'])->name('settings.password');

        Route::resource('users', UserController::class)->except(['show']);

        Route::get('email-settings', [EmailSettingController::class, 'edit'])->name('email-settings.edit');
        Route::put('email-settings', [EmailSettingController::class, 'update'])->name('email-settings.update');
        Route::post('email-settings/test', [EmailSettingController::class, 'sendTest'])->name('email-settings.test');

        Route::resource('ai', AiIntegrationController::class)->except(['show'])->parameters(['ai' => 'integration']);
        Route::post('ai/{integration}/test', [AiIntegrationController::class, 'test'])->name('ai.test');

        Route::resource('cohorts', CohortController::class)->except(['show']);

        Route::resource('ventures', AdminVentureController::class)->except(['show']);
        Route::post('ventures/{venture}/approve', [AdminVentureController::class, 'approve'])->name('ventures.approve');
        Route::post('ventures/{venture}/reject', [AdminVentureController::class, 'reject'])->name('ventures.reject');

        Route::resource('investors', AdminInvestorController::class)->except(['show']);
        Route::post('investors/{investor}/approve', [AdminInvestorController::class, 'approve'])->name('investors.approve');
        Route::post('investors/{investor}/reject', [AdminInvestorController::class, 'reject'])->name('investors.reject');

        Route::resource('mentors', MentorController::class)->except(['show']);
    });
});

/*
|--------------------------------------------------------------------------
| Public page catch-all (must stay LAST so it never shadows /admin/*)
|--------------------------------------------------------------------------
*/
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
