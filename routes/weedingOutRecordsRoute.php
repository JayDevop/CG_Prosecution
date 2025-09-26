<?php


use App\Http\Controllers\WeedingController;
use Illuminate\Support\Facades\Route;

Route::get('/weeding', function () {
    return 'All weeding out records Route';
});


Route::middleware(['CircleDepartmentDistrictRoleCheck', 'AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    Route::prefix('weeding')->group(function () {
        Route::get('/', function () { return 'All weeding out records Route'; });

        // Route::get('/weeding-out-records-entry-form', [WeedingController::class, 'weedingOutEntry'])->name('weed.weedingOutEntry');
        Route::post('/save-weeding-out-records', [WeedingController::class, 'saveWeedingOutRecords'])->name('weed.saveWeedingOutRecords');
        Route::get('/weeding-out-records-list', [WeedingController::class, 'weedingOutList'])->name('weed.weedingOutList');

        Route::get('/weeding-out/edit/{id}', [WeedingController::class, 'editWeedingOut'])->name('weed.editWeedingOut');
        Route::put('/weeding-out/update/{id}', [WeedingController::class, 'updateWeedingOut'])->name('weed.updateWeedingOut');
    });
});

Route::middleware([ 'AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    Route::prefix('weeding')->group(function () {
        Route::get('/', function () { return 'All weeding out records Route'; });

        Route::get('/weeding-out-records-entry-form', [WeedingController::class, 'weedingOutEntry'])->name('weed.weedingOutEntry');
    });
});


Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    Route::prefix('weeding')->group(function () {
        // Route::match(['get'], '/prapatra-b-entry-export',[ChallengeController::class, 'exportPrapatraBExcel'])->name('hundred.exportPrapatraBExcel');

    });
});



