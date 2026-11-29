<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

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

// トップページ
Route::redirect('/', '/login');

// 管理者ログイン画面
Route::get('/admin/login', function () {
    return view('admin.admin-login');
})->middleware('guest')->name('admin.login');

// 管理者ログイン処理
Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['guest', 'throttle:login'])
    ->name('admin.login.store');

// 認証済みユーザー
Route::middleware('auth')->group(function () {

    // ログイン後の遷移先
    Route::get('/home', function () {
        if (auth()->user()->admin_status) {
            return redirect()->route('admin.attendance.index');
        }

        return redirect()->route('attendance.create');
    })->name('home');

    // 既存Bladeの詳細リンクに対応
    Route::get('/attendance/{id}', function ($id) {
        if (auth()->user()->admin_status) {
            return redirect()->route('admin.attendance.show', $id);
        }

        return redirect()->route('attendance.show', $id);
    })->whereNumber('id');

    // 一般ユーザー
    Route::middleware('general')->group(function () {

        Route::get('/attendance', [AttendanceController::class, 'create'])
            ->name('attendance.create');

        Route::get('/attendance/list', [AttendanceController::class, 'index'])
            ->name('attendance.index');

        Route::get('/attendance/detail/{id}', [AttendanceController::class, 'show'])
            ->name('attendance.show');
    });

    // 一般ユーザー・管理者共通
    Route::get('/stamp_correction_request/list', [ApplicationController::class, 'index'])
        ->name('application.index');

    // 管理者
    Route::middleware('admin')->group(function () {

        Route::prefix('admin')->name('admin.')->group(function () {

            Route::get('/attendance/list', [AdminAttendanceController::class, 'index'])
                ->name('attendance.index');

            Route::get('/attendance/{id}', [AdminAttendanceController::class, 'show'])
                ->name('attendance.show');

            Route::get('/staff/list', [AdminStaffController::class, 'index'])
                ->name('staff.index');

            Route::get('/attendance/staff/{id}', [AdminStaffController::class, 'show'])
                ->name('staff.show');

            // 管理者ログアウト処理
            Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
        });

        // 管理者用修正申請承認画面
        Route::get('/stamp_correction_request/approve/{attendance_correct_request_id}', [AdminApplicationController::class, 'show'])
            ->name('admin.application.show');
    });
});
