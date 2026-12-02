<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdministrationYearController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuditTrailController;
use App\Http\Controllers\BirthdayController;
use App\Http\Controllers\ExecutiveController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\OthersController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SecretaryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\GiftController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\UnsplashController;
use App\Http\Controllers\SiteContentController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name(name: 'profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name(name: 'profile.update');
});

// Super admin (graduate forum supervisors): view only. Audit trail + the list of admins.
Route::middleware(['auth', 'role:super'])->prefix('superadmin')->group(function () {
    Route::get('/audit', [AuditTrailController::class, 'index'])->name('audit.index');
    Route::get('/audit/export', [AuditTrailController::class, 'export'])->name('audit.export');
    Route::get('/', [SuperAdminController::class, 'index'])->name('superadmin.index');
});

// Developer only: accounts, protected settings and the deletions nobody else may do.
Route::middleware(['auth', 'role:developer'])->prefix('developer')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'developerDashboard'])->name('developer.dashboard');

    // accounts
    Route::get('/create-admin', [SuperAdminController::class, 'create'])->name('superadmin.create');
    Route::post('/store-admin', [SuperAdminController::class, 'store'])->name('superadmin.store');
    Route::delete('/delete-admin/{id}', [SuperAdminController::class, 'destroy'])->name('superadmin.destroy');
    Route::get('/createSuper', [SuperAdminController::class, 'createSuper'])->name('developer.createSuper');
    Route::post('/storeSuper', [SuperAdminController::class, 'storeSuper'])->name('developer.storeSuper');
    Route::delete('/super-delete/{id}', [SuperAdminController::class, 'destroySuper'])->name('developer.destroy-super');
    Route::get('/accounts/{user}/edit', [DeveloperController::class, 'editAccount'])->name('developer.accounts.edit');
    Route::put('/accounts/{user}', [DeveloperController::class, 'updateAccount'])->name('developer.accounts.update');

    // health, errors, backups
    Route::get('/health', [HealthController::class, 'index'])->name('developer.health');
    Route::post('/health/test-mail', [HealthController::class, 'testMail'])->name('developer.health.mail');
    Route::post('/health/archive', [HealthController::class, 'archive'])->name('developer.health.archive');
    Route::post('/health/snapshot', [HealthController::class, 'snapshot'])->name('developer.health.snapshot');
    Route::post('/health/errors/{error}/resolve', [HealthController::class, 'resolve'])->name('developer.health.resolve');
    Route::delete('/health/errors/resolved', [HealthController::class, 'clearResolved'])->name('developer.health.clear');

    // protected settings
    Route::put('/settings', [DeveloperController::class, 'updateSettings'])->name('developer.settings.update');

    // deletions reserved for the developer
    Route::delete('/subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');
    Route::delete('/attendance/record/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');

});

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Ojo Executive Operations
    Route::get('/create-executive', [ExecutiveController::class, 'createEx'])->name('executives.create');
    Route::post('/createPost', [ExecutiveController::class, 'addEntry'])->name('executives.addEntry');
    Route::get('/executives/{executive}/edit', [ExecutiveController::class, 'editEx'])->name('executives.edit');
    Route::put('/executives/{executive}/update', [ExecutiveController::class, 'saveEntry'])->name('executives.update');
    Route::delete('/executives/{executive}/destroy', [ExecutiveController::class, 'destroy'])->name('executives.delete');
    // Other Executive Operations [secretaries]
    Route::get('/executivesOth', [SecretaryController::class, 'createSec'])->name('secretaries.create');
    Route::post('/createOth', [SecretaryController::class, 'addEntry'])->name('secretaries.addEntry');
    Route::get('/executivesOth/{secretary}/edit', [SecretaryController::class, 'editSec'])->name('secretaries.edit');
    Route::put('/executivesOth/{secretary}/update', [SecretaryController::class, 'saveEntry'])->name('secretaries.update');
    Route::delete('/executivesOth/{secretary}/destroy', [SecretaryController::class, 'destroySec'])->name('secretaries.delete');
    // Gallery Operations
    Route::get('gallery/create', [GalleryController::class, 'createGallery'])->name('galleries.create');
    Route::post('gallery/store', [GalleryController::class, 'storeGallery'])->name('galleries.store');
    Route::get('gallery/{gallery}/edit', [GalleryController::class, 'editGallery'])->name('galleries.edit');
    Route::put('gallery/{gallery}', [GalleryController::class, 'updateGallery'])->name('galleries.update');
    Route::delete('/gallery/{gallery}/delete', [GalleryController::class, 'deleteGallery'])->name('galleries.delete');
    // Announcement Operations
    Route::get('announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('announcements/store', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}/delete', [AnnouncementController::class, 'delete'])->name('announcements.delete');
    // Birthday Operations
    Route::get('birthdays/create', [BirthdayController::class, 'create'])->name('birthdays.create');
    Route::post('birthdays/store', [BirthdayController::class, 'store'])->name('birthdays.store');
    Route::get('birthdays/{birthday}/edit', [BirthdayController::class, 'edit'])->name('birthdays.edit');
    Route::put('birthdays/{birthday}', [BirthdayController::class, 'update'])->name('birthdays.update');
    Route::delete('/birthdays/{birthday}/delete', [BirthdayController::class, 'delete'])->name('birthdays.delete');
    // Leader Operations
    // Newsletter Operations
    Route::resource('templates', TemplateController::class);
    Route::get('/createTemp', [TemplateController::class, 'create'])->name('templates.create');
    Route::get('/Newsletter', [TemplateController::class, 'index'])->name('templates.index');
    Route::post('/templates/{template}/send', [TemplateController::class, 'send'])->name('templates.send');
    Route::post('/templates/{template}/retry-failed', [TemplateController::class, 'retryFailed'])->name('templates.retry');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/{program}', [AttendanceController::class, 'show'])->name('attendance.show');
    Route::post('/attendance/{program}/toggle', [AttendanceController::class, 'toggle'])->name('attendance.toggle');
    Route::post('/attendance/{program}/checkout-all', [AttendanceController::class, 'checkoutAll'])->name('attendance.checkoutAll');
    Route::post('/attendance/{program}/manual', [AttendanceController::class, 'manual'])->name('attendance.manual');
    Route::get('/attendance/{program}/export', [AttendanceController::class, 'export'])->name('attendance.export');
    Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{message}/replied', [ContactMessageController::class, 'toggleReplied'])->name('messages.replied');
    Route::delete('/messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('/gifts', [GiftController::class, 'index'])->name('gifts.index');
    Route::post('/gifts/{gift}/confirm', [GiftController::class, 'confirm'])->name('gifts.confirm');
    Route::delete('/gifts/{gift}', [GiftController::class, 'destroy'])->name('gifts.destroy');
    Route::get('/subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
    Route::get('/subscribers/export', [SubscriberController::class, 'export'])->name('subscribers.export');
    // Program Operations
    Route::get('/create-program', [ProgramController::class, 'createPro'])->name('programs.create');
    Route::post('/create-programPost', [ProgramController::class, 'addEntry'])->name('programs.addEntry');
    Route::get('/programs/{program}/edit', [ProgramController::class, 'editPro'])->name('programs.edit');
    Route::put('/programs/{program}/update', [ProgramController::class, 'saveEntry'])->name('programs.saveEntry');
    Route::delete('/programs/{program}/destroy', [ProgramController::class, 'destroyPro'])->name('programs.destroy');
    // Activities Operations
    Route::get('/create-activities', [ActivityController::class, 'createAct'])->name('activities.create');
    Route::post('/create-activitiesPost', [ActivityController::class, 'addEntry'])->name('activities.addEntry');
    Route::get('/activities/{activity}/edit', [ActivityController::class, 'editAct'])->name('activities.edit');
    Route::put('/activities/{activity}/update', [ActivityController::class, 'saveEntry'])->name('activities.saveEntry');
    Route::delete('/activities/{activity}/destroy', [ActivityController::class, 'destroy'])->name('activities.destroy');
    // Faq Operations
    Route::get('/create-faqs', [FaqController::class, 'createFaq'])->name('faqs.create');
    Route::post('/create-faqPost', [FaqController::class, 'addEntry'])->name('faqs.addEntry');
    Route::get('/faqs/{faq}/edit', [FaqController::class, 'editFaq'])->name('faqs.edit');
    Route::put('/faqs/{faq}/update', [FaqController::class, 'saveEntry'])->name('faqs.saveEntry');
    Route::delete('/faqs/{faq}/destroy', [FaqController::class, 'destroy'])->name('faqs.destroy');
    // Administration Year Operations
    Route::get('/admin-year', [AdministrationYearController::class, 'index'])->name('admin-year.index');
    Route::post('/admin-year', [AdministrationYearController::class, 'storeOrUpdate'])->name('admin-year.storeOrUpdate');
    // SiteContent Operations
    Route::prefix('admin')->group(function () {
        Route::get('/unsplash', [UnsplashController::class, 'search'])->name('admin.unsplash');
        Route::get('social/edit', [SiteContentController::class, 'editSocial'])->name('social.edit');
        Route::post('social/update', [SiteContentController::class, 'updateSocial'])->name('social.update');
        Route::get('landing/edit', [SiteContentController::class, 'editLanding'])->name('landing.edit');
        Route::post('landing/update', [SiteContentController::class, 'updateLanding'])->name('landing.update');
        Route::get('team/create', [SiteContentController::class, 'createTeam'])->name('team.create');
        Route::post('team/store', [SiteContentController::class, 'storeTeam'])->name('team.store');
        Route::get('team/{team}/edit', [SiteContentController::class, 'editTeam'])->name('team.edit');
        Route::put('team/{team}', [SiteContentController::class, 'updateTeam'])->name('team.update');
        Route::delete('/team/{team}/delete', [SiteContentController::class, 'deleteTeam'])->name('team.delete');
        Route::get('images/create', [SiteContentController::class, 'createImage'])->name('images.create');
        Route::post('images/store', [SiteContentController::class, 'storeImage'])->name('images.store');
        Route::get('images/{group}/edit', [SiteContentController::class, 'editImage'])->name('images.edit');
        Route::put('images/{group}', [SiteContentController::class, 'updateImage'])->name('images.update');
        Route::delete('/images/{group}/delete', [SiteContentController::class, 'deleteImage'])->name('images.delete');
        Route::get('hero/create', [SiteContentController::class, 'createHeroImage'])->name('hero.create');
        Route::post('hero/store', [SiteContentController::class, 'storeHeroImage'])->name('hero.store');
        Route::delete('/hero/{hero}/delete', [SiteContentController::class, 'deleteHeroImage'])->name('hero.delete');
    });
});

// Landing Page Content Management Routes
// HomePage
Route::get('/', [OthersController::class, 'welcome'])->name('welcome');
// About Us
Route::get('/aboutus', [OthersController::class, 'aboutus'])->name('aboutus');
// Contact
Route::get('/contact', [OthersController::class, 'contactus'])->name('contact');
Route::post('/contact/send', [OthersController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');
// Subscribe
Route::post('/subscribe', [OthersController::class, 'subscribe'])->middleware('throttle:6,1')->name('subscribe');
Route::get('/unsubscribe/{email}', [OthersController::class, 'unsubscribe'])->middleware('signed')->name('unsubscribe');
Route::post('/unsubscribe/{email}', [OthersController::class, 'unsubscribeConfirm'])->middleware('signed')->name('unsubscribe.confirm');
// Executive
Route::get('/executives', [ExecutiveController::class, 'index'])->name('executives.index');
// Gallery
Route::get('/galleries', [GalleryController::class, 'index'])->name('galleries.index');
// Program
Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/program/{program}', [ProgramController::class, 'showPro'])->name('programs.show');
// Announcement
Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('announcements/{announcement}/show', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/birthdays', [BirthdayController::class, 'index'])->name('birthdays.index');
Route::post('/gift', [GiftController::class, 'store'])->middleware('throttle:6,1')->name('gift.store');
Route::get('/checkin/{token}', [CheckInController::class, 'show'])->name('checkin.show');
Route::post('/checkin/{token}', [CheckInController::class, 'in'])->middleware('throttle:60,1')->name('checkin.in');
Route::post('/checkin/{token}/out', [CheckInController::class, 'out'])->middleware('throttle:60,1')->name('checkin.out');
// Scheduled jobs (Vercel Cron). Protected by the CRON_SECRET bearer token.
Route::get('/cron/daily', [CronController::class, 'daily'])->name('cron.daily');
Route::get('/cron/monthly', [CronController::class, 'monthly'])->name('cron.monthly');
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

require __DIR__.'/auth.php';
