<?php


use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\UtilityController;
use Illuminate\Support\Facades\Route;

Route::get('/hundreddays', function () {
    return 'All HundredDays Route';
});


Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions','CircleDepartmentDistrictRoleCheck'])->group(function () {
    Route::prefix('hundreddays')->group(function () {
        Route::get('/', function () {
            return 'All hundreddaysRoutes';
        });
        Route::get('/dashboard-hundred-day', function () {
            return view('admin.hundred-days.dashboard-hunder-days');
        })->name('hundred.dashboardHundredDays');

        // Route::get('/action-plan-entry-form', function () {
        //     return view('admin.hundred-days.action-plan-entry-form');
        // })->name('hundred.HundredDaysActionForm');

        Route::match(['get', 'post'], '/action-plan-entry-form',[ChallengeController::class, 'actionPlanEntryForm'])->name('hundred.HundredDaysActionForm');
        Route::match(['get'], '/action-plan-entry-list',[ChallengeController::class, 'actionPlanEntryList'])->name('hundred.HundredDaysEntrylist');
        Route::match(['get', 'post'], '/prapatra-b-entry-form',[ChallengeController::class, 'prapatraBEntryForm'])->name('hundred.HundredDaysEntryForm');
        Route::match(['get'], '/prapatra-b-entry-list',[ChallengeController::class, 'prapatraBEntryList'])->name('hundred.prapatraBEntryList');
        Route::post('/action-plan-entry-update', [ChallengeController::class, 'updateActionPlanEntry'])->name('hundred.HundredDaysEntryUpdate');
        Route::match(['get'], '/prapatra-b-entry-edit/{id}', [ChallengeController::class, 'prapatraBEdit'])->name('hundred.prapatraBEdit');
        Route::post('/prapatra-b-entry-edit/{id}', [ChallengeController::class, 'prapatraBEditAction'])->name('hundred.prapatraBEditAction');
        // Route::match(['get'], '/prapatra-b-entry-export',[ChallengeController::class, 'exportPrapatraBExcel'])->name('hundred.exportPrapatraBExcel');

    });
});


Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    Route::prefix('hundreddays')->group(function () {
        Route::match(['get'], '/prapatra-b-entry-export',[ChallengeController::class, 'exportPrapatraBExcel'])->name('hundred.exportPrapatraBExcel');

    });
});



