<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// The third throttle value names the counter. Without it every limited route shares one count per visitor.
Route::get('/', [PageController::class, 'home']);
Route::view('/explore', 'explore');
Route::get('/project/{project:slug}', [PageController::class, 'project']);
Route::get('/u/{user}', [PageController::class, 'profile'])->whereNumber('user');
Route::get('/kreator', fn () => view('creators'));
Route::get('/leaderboard', [PageController::class, 'leaderboard']);
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{service}', [ServiceController::class, 'show']);
Route::get('/services/{service}/wa', [ServiceController::class, 'contact'])->middleware('throttle:20,1,wa');
Route::get('/articles', [PageController::class, 'articles']);
Route::get('/articles/{article}', [PageController::class, 'article']);
Route::get('/event', [PageController::class, 'events']);
Route::post('/event/notify', [PageController::class, 'notifyEvents'])->middleware(['auth', 'throttle:20,1,event-notify']);
foreach (['about', 'guidelines', 'terms-of-service', 'privacy-policy'] as $page) {
    Route::view('/'.$page, 'pages.'.$page);
}

Route::middleware('guest')->group(function () {
    Route::get('/kreator/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/kreator/login', [AuthController::class, 'login'])->middleware('throttle:10,1,login');
    Route::get('/kreator/register', [AuthController::class, 'showRegister']);
    Route::post('/kreator/register', [AuthController::class, 'register'])->middleware('throttle:10,1,register');
    Route::get('/kreator/verify', [AuthController::class, 'showVerify']);
    Route::post('/kreator/verify', [AuthController::class, 'verify'])->middleware('throttle:10,1,verify');
    Route::post('/kreator/verify/resend', [AuthController::class, 'resendVerify'])->middleware('throttle:5,1,verify-resend');
    Route::view('/kreator/forgot-password', 'auth.forgot');
    Route::post('/kreator/forgot-password', [AuthController::class, 'sendOtp'])->middleware('throttle:5,1,forgot');
    Route::view('/kreator/reset-password', 'auth.reset');
    Route::post('/kreator/reset-password', [AuthController::class, 'reset'])->middleware('throttle:5,1,reset');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::controller(AccountController::class)->group(function () {
        Route::get('/kreator/account', 'show');
        Route::post('/kreator/account/collab', 'collab');
        Route::post('/kreator/account/password', 'password')->middleware('throttle:10,1,password');
        Route::post('/kreator/account/email', 'email')->middleware('throttle:5,1,email');
        Route::post('/kreator/account/email/confirm', 'confirmEmail')->middleware('throttle:10,1,email-confirm');
        Route::post('/kreator/daily-xp', 'daily');
        Route::post('/kreator/account/recovery', 'recovery')->middleware('throttle:5,1,recovery');
        Route::post('/kreator/account/recovery/confirm', 'confirmRecovery')->middleware('throttle:10,1,recovery-confirm');
        Route::delete('/kreator/account', 'destroy')->middleware('throttle:5,1,account-delete');
    });
    Route::post('/project/{project:slug}/report', [ReportController::class, 'project'])->middleware('throttle:10,1,report');
    Route::post('/services/{service}/report', [ReportController::class, 'service'])->middleware('throttle:10,1,report');
    Route::post('/u/{user}/report', [ReportController::class, 'profile'])->whereNumber('user')->middleware('throttle:10,1,report');
    Route::post('/kreator/jobs/{vacancy}/report', [ReportController::class, 'vacancy'])->middleware('throttle:10,1,report');
    Route::controller(DashboardController::class)->group(function () {
        Route::get('/kreator/dashboard', 'show');
        Route::post('/kreator/devlogs', 'storeDevlog')->middleware('throttle:10,1,devlog');
        Route::delete('/kreator/devlogs/{devlog}', 'destroyDevlog');
        Route::post('/kreator/invites/{project}', 'invite')->whereNumber('project');
        Route::get('/kreator/notifications/{notification}', 'openNotification')->whereUuid('notification');
        Route::post('/kreator/notifications/read', 'readNotifications');
    });
    Route::post('/kreator/devlogs/{devlog}/report', [ReportController::class, 'devlog'])->middleware('throttle:10,1,report');
    Route::controller(ProjectController::class)->group(function () {
        Route::get('/kreator/profile', 'editProfile');
        Route::post('/kreator/profile', 'updateProfile');
        Route::post('/kreator/profile/image', 'updateImage')->middleware('throttle:20,1,profile-image');
        Route::get('/kreator/my-projects', 'mine');
        Route::get('/kreator/creators', 'creators')->middleware('throttle:60,1,creators');
        Route::get('/kreator/projects/create', 'create');
        Route::post('/kreator/projects', 'store');
        Route::get('/kreator/projects/{project}/edit', 'edit');
        Route::put('/kreator/projects/{project}', 'update');
        Route::delete('/kreator/projects/{project}', 'destroy');
    });
    Route::controller(ServiceController::class)->group(function () {
        Route::get('/kreator/services', 'mine');
        Route::get('/kreator/services/create', 'create');
        Route::post('/kreator/services', 'store');
        Route::get('/kreator/services/{service}/edit', 'edit');
        Route::put('/kreator/services/{service}', 'update');
        Route::delete('/kreator/services/{service}', 'destroy');
        Route::post('/kreator/services/{service}/orders/{client}', 'order');
        Route::post('/services/{service}/review', 'review')->middleware('throttle:10,1,service-review');
    });
    Route::controller(BoardController::class)->group(function () {
        Route::get('/kreator/jobs', 'jobs');
        Route::post('/kreator/jobs', 'storeJob')->middleware('throttle:10,1,job');
        Route::delete('/kreator/jobs/{vacancy}', 'destroyJob');
        Route::get('/kreator/gallery', 'gallery');
        Route::post('/kreator/photos', 'storePhoto')->middleware('throttle:20,1,photo');
        Route::delete('/kreator/photos/{photo}', 'destroyPhoto');
        Route::get('/kreator/rewards', 'rewards');
        Route::post('/kreator/rewards/{reward}', 'redeem');
    });
});

Route::middleware(['auth', 'can:admin'])->prefix('admin')->group(function () {
    Route::delete('/reports/{report}', [AdminController::class, 'destroyReport']);
    Route::controller(AdminController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('/works/{project}/verify', 'verify');
        Route::post('/works/{project}/reject', 'reject');
        Route::post('/works/{project}/checked', 'checked');
        Route::post('/works/{project}/feature', 'feature');
        Route::delete('/works/{project}', 'destroyProject');
        Route::post('/services/{service}/verify', 'verifyService');
        Route::post('/services/{service}/reject', 'rejectService');
        Route::post('/services/{service}/checked', 'checkedService');
        Route::delete('/services/{service}', 'destroyService');
        Route::delete('/service-reviews/{review}', 'destroyServiceReview');
        Route::delete('/users/{user}', 'destroyUser');
        Route::delete('/reviews/{review}', 'destroyReview');
    });
    Route::controller(ContentController::class)->prefix('content/{kind}')->group(function () {
        Route::get('/', 'index');
        Route::post('/{id?}', 'save')->whereNumber('id');
        Route::delete('/{id}', 'destroy')->whereNumber('id');
    });
});
