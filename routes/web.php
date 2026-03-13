<?php

use App\Http\Controllers\Admin\ProfessionalManagementController;
use App\Http\Controllers\Admin\ProfessionalVerificationController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\SpecializationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('guest.dashboard');
});

use App\Http\Controllers\Guest\GuestController;

// Route untuk Dashboard Guest (Halaman Depan)
Route::get('/', [GuestController::class, 'index'])->name('guest.dashboard');
Route::get('/tentang-kami', [GuestController::class, 'about'])->name('guest.about');


Route::get('/dashboard', function () {
    $user = auth()->user();
    $role = strtolower(trim($user->role ?? ''));

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'profesional') {
        return redirect()->route('professional.dashboard');
    } elseif ($role === 'user') {
        return redirect()->route('client.dashboard');
    }

    return view('dashboard'); // Fallback jika role tidak dikenali
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Role-based routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Admin Profile Management
    Route::get('/admin/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::patch('/admin/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('admin.profile.update');

    // Professional Management
    Route::get('/admin/professionals', [ProfessionalVerificationController::class, 'index'])->name('admin.professionals.index');
    Route::patch('/admin/professionals/{professional}/verify', [ProfessionalVerificationController::class, 'verify'])->name('admin.professionals.verify');
    Route::delete('/admin/professionals/{professional}', [ProfessionalVerificationController::class, 'destroy'])->name('admin.professionals.destroy');

    // User (Patient) Management CRUD
    Route::resource('admin/users', UserManagementController::class)->names('admin.users');

    // Professional Data Management CRUD (List & Edit)
    Route::resource('admin/professionals-list', ProfessionalManagementController::class)
        ->names('admin.professionals_list')
        ->parameters(['professionals-list' => 'professional']);

    // Specialization Management
    Route::resource('admin/specializations', SpecializationController::class)->names('admin.specializations');

    // Finance Management (Admin)
    Route::get('/admin/finance', [\App\Http\Controllers\Admin\FinanceController::class, 'index'])->name('admin.finance.index');
    Route::post('/admin/finance/settings', [\App\Http\Controllers\Admin\FinanceController::class, 'updateSettings'])->name('admin.finance.settings');
    Route::patch('/admin/finance/{withdrawal}/approve', [\App\Http\Controllers\Admin\FinanceController::class, 'approve'])->name('admin.finance.approve');
    Route::patch('/admin/finance/{withdrawal}/reject', [\App\Http\Controllers\Admin\FinanceController::class, 'reject'])->name('admin.finance.reject');

    // Review Moderation
    Route::resource('admin/reviews', \App\Http\Controllers\Admin\ReviewController::class)
        ->only(['index', 'destroy'])
        ->names('admin.reviews');
    Route::post('admin/reviews/{review}/reply', [\App\Http\Controllers\Admin\ReviewController::class, 'reply'])->name('admin.reviews.reply');

    // User Reports Management
    Route::get('/admin/reports', [\App\Http\Controllers\Admin\UserReportController::class, 'index'])->name('admin.reports.index');
    Route::patch('/admin/reports/{report}', [\App\Http\Controllers\Admin\UserReportController::class, 'update'])->name('admin.reports.update');

    // User Sanctions (Ban/Warn)
    Route::post('/admin/users/{user}/ban', [\App\Http\Controllers\Admin\UserSanctionController::class, 'ban'])->name('admin.users.ban');
    Route::post('/admin/users/{user}/unban', [\App\Http\Controllers\Admin\UserSanctionController::class, 'unban'])->name('admin.users.unban');
    Route::post('/admin/users/{user}/warn', [\App\Http\Controllers\Admin\UserSanctionController::class, 'sendWarning'])->name('admin.users.warn');
    Route::get('/admin/users/{user}/warnings', [\App\Http\Controllers\Admin\UserSanctionController::class, 'history'])->name('admin.users.warnings');
});

Route::middleware(['auth', 'role:profesional'])->group(function () {
    Route::get('/professional/dashboard', [\App\Http\Controllers\Professional\DashboardController::class, 'index'])
        ->name('professional.dashboard');

    // Professional Profile Management
    Route::get('/professional/profile', [\App\Http\Controllers\Professional\ProfessionalProfileController::class, 'edit'])->name('professional.profile.edit');
    Route::patch('/professional/profile', [\App\Http\Controllers\Professional\ProfessionalProfileController::class, 'update'])->name('professional.profile.update');

    // Schedule Management
    Route::resource('professional/schedules', \App\Http\Controllers\Professional\ScheduleController::class)->names('professional.schedules');

    // Review Management for Professionals
    Route::get('/professional/reviews', [\App\Http\Controllers\Professional\ReviewController::class, 'index'])->name('professional.reviews.index');
    Route::post('/professional/reviews/{review}/reply', [\App\Http\Controllers\Professional\ReviewController::class, 'reply'])->name('professional.reviews.reply');

    // Settings
    Route::get('/professional/settings', [\App\Http\Controllers\Professional\SettingsController::class, 'index'])->name('professional.settings.index');
    Route::put('/professional/settings', [\App\Http\Controllers\Professional\SettingsController::class, 'update'])->name('professional.settings.update');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/client/dashboard', [\App\Http\Controllers\Client\DashboardController::class, 'index'])
        ->name('client.dashboard');

    // AJAX route for getting schedules
    // This must be defined BEFORE the resource route to avoid being caught by the {appointment} parameter
    Route::get('/client/appointments/get-schedules', [\App\Http\Controllers\Client\AppointmentController::class, 'getSchedules'])
        ->name('client.appointments.getSchedules');

    // Appointment routes for clients
    Route::resource('client/appointments', \App\Http\Controllers\Client\AppointmentController::class)
        ->names([
            'index' => 'client.appointments.index',
            'create' => 'client.appointments.create',
            'store' => 'client.appointments.store',
            'show' => 'client.appointments.show',
            'edit' => 'client.appointments.edit',
            'update' => 'client.appointments.update',
            'destroy' => 'client.appointments.destroy',
        ]);

    // Psychologist routes for clients
    Route::get('/client/psychologists', [\App\Http\Controllers\Client\PsychologistController::class, 'index'])
        ->name('client.psychologists.index');
    Route::get('/client/psychologists/{psychologist}', [\App\Http\Controllers\Client\PsychologistController::class, 'show'])
        ->name('client.psychologists.show');

    // AJAX routes for psychologists
    Route::get('/client/psychologists/search', [\App\Http\Controllers\Client\PsychologistController::class, 'search'])
        ->name('client.psychologists.search');
    Route::get('/client/psychologists/specialization/{specialization}', [\App\Http\Controllers\Client\PsychologistController::class, 'getBySpecialization'])
        ->name('client.psychologists.bySpecialization');

    // Client Profile Management
    Route::get('/client/profile-data', [\App\Http\Controllers\Client\ClientProfileController::class, 'edit'])->name('client.profile.edit');
    Route::patch('/client/profile-data', [\App\Http\Controllers\Client\ClientProfileController::class, 'update'])->name('client.profile.update');

    // Mood routes for clients
    Route::resource('moods', \App\Http\Controllers\Client\MoodController::class)->only(['index', 'store']);

    // Self Assessment Routes
    Route::get('/client/self-assessments', [\App\Http\Controllers\Client\SelfAssessmentController::class, 'index'])->name('client.self_assessments.index');
    Route::get('/client/self-assessments/download/{selfAssessment}', [\App\Http\Controllers\Client\SelfAssessmentController::class, 'download'])->name('client.self_assessments.download');
    Route::get('/client/self-assessments/{type}', [\App\Http\Controllers\Client\SelfAssessmentController::class, 'show'])->name('client.self_assessments.show');
    Route::post('/client/self-assessments/{type}', [\App\Http\Controllers\Client\SelfAssessmentController::class, 'store'])->name('client.self_assessments.store');

    // Payment Routes
    Route::get('/client/appointments/{appointment}/payment', [\App\Http\Controllers\Client\AppointmentController::class, 'payment'])->name('client.appointments.payment');
    Route::post('/client/appointments/{appointment}/payment', [\App\Http\Controllers\Client\AppointmentController::class, 'processPayment'])->name('client.appointments.processPayment');

    // Top Up Routes
    Route::get('/client/topup', [\App\Http\Controllers\Client\TopUpController::class, 'index'])->name('client.topup.index');
    Route::get('/client/topup/create', [\App\Http\Controllers\Client\TopUpController::class, 'create'])->name('client.topup.create');
    Route::post('/client/topup', [\App\Http\Controllers\Client\TopUpController::class, 'store'])->name('client.topup.store');
    Route::get('/client/topup/{topUp}/payment', [\App\Http\Controllers\Client\TopUpController::class, 'payment'])->name('client.topup.payment');
    Route::post('/client/topup/{topUp}/process', [\App\Http\Controllers\Client\TopUpController::class, 'process'])->name('client.topup.process');

    // Review Routes
    Route::get('/client/appointments/{appointment}/review', [\App\Http\Controllers\Client\ReviewController::class, 'create'])->name('client.reviews.create');
    Route::post('/client/appointments/{appointment}/review', [\App\Http\Controllers\Client\ReviewController::class, 'store'])->name('client.reviews.store');

    // Referral Letter Routes
    Route::get('/client/referral-letters', [\App\Http\Controllers\Client\ReferralLetterController::class, 'index'])->name('client.referrals.index');
    Route::get('/client/referral-letters/{referralLetter}/download', [\App\Http\Controllers\Client\ReferralLetterController::class, 'download'])->name('client.referrals.download');

    // Settings
    Route::get('/client/settings', [\App\Http\Controllers\Client\SettingsController::class, 'index'])->name('client.settings.index');
    Route::patch('/client/settings', [\App\Http\Controllers\Client\SettingsController::class, 'update'])->name('client.settings.update');

    //Faq
    Route::get('/client/faq', [\App\Http\Controllers\Client\FaqController::class, 'faq'])->name('client.faq');

    
});

// Route accessible by admin and professional
Route::middleware(['auth', 'role:admin,profesional'])->group(function () {
    Route::get('/management/reports', function () {
        return view('management.reports');
    })->name('management.reports');

    // Route untuk melihat dokumen profesional secara aman
    Route::get('/document/view/{id}/{type}', [\App\Http\Controllers\Professional\ProfessionalProfileController::class, 'showDocument'])->name('professional.document.show');
});

// Route untuk mengambil data wilayah (AJAX)
Route::get('/regions/cities/{provinceId}', [\App\Http\Controllers\RegionController::class, 'getCities'])->name('regions.cities');

use App\Http\Controllers\Professional\AppointmentController;

Route::middleware(['auth', 'role:profesional'])->prefix('professional')->name('professional.')->group(function () {
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::get('/appointments/{appointment}/medical-record', [AppointmentController::class, 'editMedicalRecord'])->name('appointments.medical_record');
    Route::put('/appointments/{appointment}/medical-record', [AppointmentController::class, 'updateMedicalRecord'])->name('appointments.medical_record.update');

    // Referral Letter Routes
    Route::get('/referrals', [\App\Http\Controllers\Professional\ReferralLetterController::class, 'index'])->name('referrals.index');
    Route::get('/referrals/create/{appointment}', [\App\Http\Controllers\Professional\ReferralLetterController::class, 'create'])->name('referrals.create');
    Route::post('/referrals/{appointment}', [\App\Http\Controllers\Professional\ReferralLetterController::class, 'store'])->name('referrals.store');
    Route::get('/referrals/{referralLetter}', [\App\Http\Controllers\Professional\ReferralLetterController::class, 'show'])->name('referrals.show');
});

Route::get('/professional/finance', [App\Http\Controllers\Professional\FinanceController::class, 'index'])->name('professional.finance.index');
Route::get('/professional/finance/create', [App\Http\Controllers\Professional\FinanceController::class, 'create'])->name('professional.finance.create');
Route::post('/professional/finance', [App\Http\Controllers\Professional\FinanceController::class, 'store'])->name('professional.finance.store');

// Chat Routes (Accessible by both Client and Professional)
Route::middleware(['auth'])->group(function () {
    Route::get('/chat/{appointment}', [\App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');
    Route::get('/chat/{appointment}/messages', [\App\Http\Controllers\ChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/chat/{appointment}/messages', [\App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
});

// Notification Routes (Accessible by all authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');

    // Reporting Route
    Route::post('/appointments/{appointment}/report', [\App\Http\Controllers\UserReportController::class, 'store'])->name('appointments.report');
   
});



require __DIR__.'/auth.php';
