<?php


use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\DeptServiceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WeedingController;
use App\Http\Controllers\UtilityController;
use Illuminate\Support\Facades\Route;






Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    Route::prefix('reports')->group(function () {
        Route::get('/', function () {
            return 'welcome to report';
        });

        Route::match(['get'], '/department-wise-service',[ReportController::class, 'getDepartmentWiseServiceCount'])->name('rpt.departmentWiseServiceCountData');
        Route::match(['get'], '/service-detail-list',[DeptServiceController::class, 'popularServiceList'])->name('rpt.serviceDetail');

        Route::match(['get'], '/Weeding-out-report',[ReportController::class, 'getDepartmentWiseWeedingCount'])->name('rpt.departmentWiseWeedingOutRecordsCountData');
        Route::match(['get'], '/dist-Weeding-out-report',[ReportController::class, 'getDistrictWiseWeedingCount'])->name('rpt.districtWiseWeedingOutRecordsCountData');
        Route::match(['get'], '/weeding-out-detail-list',[WeedingController::class, 'weedingOutList'])->name('rpt.weedingOutDetail');

        Route::match(['get'], '/officer-wise-weeding-out-list',[ReportController::class, 'officerWiseWeedingOutList'])->name('rpt.officerWiseWeedingOutRpr');
        Route::match(['get'], '/officer-weeding-out-by-id/{officerId}',[ReportController::class, 'officerwiseWeedingOutById'])->name('rpt.officerwiseWeedingOutById');


        Route::match(['get'], '/100-days-challenge',[ReportController::class, 'getDepartmentWiseLetter_a_and_b'])->name('rpt.departmentWise100DyasChallengeCountData');
        Route::match(['get'], '/letter-detail-list-A',[ChallengeController::class, 'actionPlanEntryList'])->name('rpt.letterA_Detail');
        Route::match(['get'], '/letter-detail-list-B',[ChallengeController::class, 'prapatraBEntryList'])->name('rpt.letterB_Detail');

        Route::match(['get'], '/innvovation-detail-list',[ReportController::class, 'getInnovationList'])->name('rpt.innovationAllList');
        Route::match(['get'], '/circle-wise-innvovation-count-list',[ReportController::class, 'getCircleWiseInnovationCount'])->name('rpt.circleWiseInnovationCount');
        Route::match(['get'], '/district-wise-innvovation-count-list',[ReportController::class, 'getDistrictWiseInnovationCount'])->name('rpt.districtWiseInnovationCount');
        Route::match(['get'], '/department-wise-innvovation-count-list',[ReportController::class, 'getDepartmentWiseInnovationCount'])->name('rpt.departmentWiseInnovationCount');

        Route::match(['get'], '/officer-wise-innvovations',[ReportController::class, 'officerwiseInnovations'])->name('rpt.officerWiseInnovations');
        Route::match(['get'], '/officer-innvovations-by-id/{officerId}',[ReportController::class, 'officerwiseInnovationsById'])->name('rpt.officerwiseInnovationsById');

        Route::match(['get'], '/category-wise-innvovations',[ReportController::class, 'categorywiseInnovations'])->name('rpt.categorywiseInnovations');
        Route::match(['get'], '/officer-innvovations-by-cat-id/{categoryId}',[ReportController::class, 'categorywiseInnovationsById'])->name('rpt.categorywiseInnovationsById');

        Route::get('/st-sc-scheme-detail-list', [ReportController::class, 'stSCSchemeDetailsList'])->name('rpt.stSCSchemeDetailsList');
         Route::match(['get'], '/department-wise-st-sc-report',[ReportController::class, 'getDepartmentWiseSTSCCount'])->name('rpt.getDepartmentWiseSTSCCount');
        /* Metwebsite Excel */

        Route::get('export-100-days', [ReportController::class, 'exportDepartmentWiseLetterAB'])->name('export.100.days');
        Route::get('export-dept-wise-wedding-rpt', [ReportController::class, 'exportDepartmentWiseWeddingOut'])->name('export.wed_out_dept_wise');
        Route::get('export-dist-wise-wedding-rpt', [ReportController::class, 'exportDistrictWiseWeddingOut'])->name('export.wed_out_dist_wise');
        Route::get('export-dept-wise-st-sc-rpt', [ReportController::class, 'exportDepartmentWiseSTSC'])->name('export.exportDepartmentWiseStSCInfo');
        Route::get('export-dept-wise-service-rpt', [ReportController::class, 'exportDepartmentWiseServiceCount'])->name('export.exportDepartmentWiseServiceCount');

    });


    Route::prefix('reports-download')->group(function () {
        Route::get('/', function () {
            return 'welcome to report download option';
        });

        Route::match(['get'], '/innvovation-detail-list-download',[ReportController::class, 'getInnovationListDownload'])->name('downlaod.innovationAllList');

    });
});



