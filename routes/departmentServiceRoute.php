<?php


use App\Http\Controllers\UtilityController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeptServiceController;


// Route::middleware('web')->group(function () {
Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    Route::prefix('departmentservice')->group(function () {
        Route::get('/', function () {
            return 'All departmentServiceRoutes';
        });
        Route::get('/dashboard-dept-service', function () {
            return view('admin.dept-service.dashboard-dept-service');
        })->name('serv.dashboardDeptService');




    });
});

Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    Route::get('/popular-services-entry-form', [DeptServiceController::class, 'popularServiceEntry'])->name('serv.popularServiceEntry');
    Route::post('/save-popular-services', [DeptServiceController::class, 'savePopularService'])->name('serv.savePopularService');
    Route::get('/popular-services-list', [DeptServiceController::class, 'popularServiceList'])->name('serv.popularServiceList');

    Route::get('/popular-service/edit/{id}', [DeptServiceController::class, 'editPopularService'])->name('serv.editPopularService');
    Route::put('/popular-service/update/{id}', [DeptServiceController::class, 'updatePopularService'])->name('serv.updatePopularService');

    Route::get('/st-sc-detail-form', [DeptServiceController::class, 'StSCSchemeDetailsEntry'])->name('serv.StSCSchemeDetailsEntry');
    Route::post('/save-st-sc-detail-form', [DeptServiceController::class, 'saveStSCSchemeDetails'])->name('serv.saveStSCSchemeDetails');

});





