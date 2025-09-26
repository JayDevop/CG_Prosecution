<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiodataOfficerCuratorController;
use App\Http\Controllers\CarouselSliderController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DataCorrectionController;
use App\Http\Controllers\DirectorsMessageController;
use App\Http\Controllers\IntroductionController;
use App\Http\Controllers\ImageGalleryController;
use App\Http\Controllers\TicketPriceController;
use App\Http\Controllers\YoutubeVideoGalleryController;
use App\Http\Controllers\UserCreationScriptController;
use Illuminate\Support\Facades\Route;
use Mews\Captcha\Facades\Captcha;
use App\Http\Middleware\SetLocale;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicController;


Route::get('/cache-clear', [Controller::class, 'getArtisanCommandClear']);
Route::get('/cache-clear-build', [Controller::class, 'getArtisanCommand']);


Route::middleware(['web', 'SetLocale'])->group(function () {

    Route::get('/', [PublicController::class, 'homepage'])->name('public.home');
    Route::get('/contact-us', [PublicController::class, 'contactUsPage'])->name('contactUs');
    Route::get('/ajax/get-contact-content', [PublicController::class, 'getContactContentAjax'])->name('ajax.contactContent');

    Route::get('lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'hi'])) {
        abort(400);
    }
    session(['locale' => $locale]);
    return redirect()->back();
});

      Route::get('file/{path}', [CarouselSliderController::class, 'showImage'])
        ->where('path', '.*')   // allow slashes in {path}
        ->name('file.show');

    Route::get('/history-constitution', [PublicController::class, 'historyConstitution'])->name('public.historyConstitution');
    Route::get('/about-us', [PublicController::class, 'aboutUsPage'])->name('public.aboutUsPage');
});



// common block
Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    //manageInnovationDashboard
    Route::get('admin/manage-innovation-dashboard', [AdminController::class, 'manageInnovationDashboard'])->name('admin.manageInnovationDashboard');
    // Route::get('admin/dashboard-new', [AdminController::class, 'dash'])->name('admin.dashboardData');

    // Route::get('admin/change-notes-status', [AdminController::class, 'notesStatus'])->name('admin.transfer');
    Route::get('admin/innovation-form', [AdminController::class, 'form'])->name('admin.form');
    Route::get('admin/innovation-form-old-entry', [AdminController::class, 'formOldEntry'])->name('admin.formOldEntry');
    Route::get('admin/innovation-list', [AdminController::class, 'innovationList'])->name('admin.innovationList');
    Route::post('admin/save-innovation-data', action: [AdminController::class, 'save_innovation'])->name('admin.saveInnovation');
    Route::post('admin/save-old-innovation-data', action: [AdminController::class, 'save_old_innovation'])->name('admin.saveOldInnovation');
    // Route::get('admin/edit-innovation/{id}', action: [AdminController::class, 'edit_innovation'])->name('admin.editInnovation');
    Route::match(['get', 'post'], 'admin/edit-innovation/{id}', [AdminController::class, 'edit_innovation'])->name('admin.editInnovation');
    Route::get('/admin/toggle-edit-permission/{id}', [AdminController::class, 'toggleEditPermission'])->name('admin.toggleEditPermission');


    Route::get('admin/profile-update', [AdminController::class, 'profileUpdate'])->name('admin.profileManualUpdate');
    Route::post('/profile-manual-update', [AdminController::class, 'profileManualSubmit'])->name('admin.profileManualSubmit');

    Route::post('/get-innovation-details', [AdminController::class, 'getInnovationDetails'])->name('list.getInnovationDetails');

    // maintainance page
    Route::get('admin/maintainance', [AdminController::class, 'maintainance_page'])->name('admin.maintainance_page');
});

// admin block
Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions', 'AdminRoleCheck'])->group(function () {
    Route::get('admin/dashboard-state', [AdminController::class, 'dashStateLanding'])->name('admin.dashboardState');
    Route::get('admin/innovation-report', [AdminController::class, 'report'])->name('admin.report');
    Route::get('admin/manage-users', [AdminController::class, 'userList'])->name('admin.userList');

    Route::get('admin/users-list', [AdminController::class, 'userListAjax'])->name('admin.userListAjax');
    Route::post('admin/create-user', [AdminController::class, 'userCreate'])->name('admin.userCreate');

    Route::get('admin/manage-officers', [AdminController::class, 'officerList'])->name('admin.officerList');
    Route::post('admin/save-officer', [AdminController::class, 'saveOfficer'])->name('admin.saveOfficer');

    Route::get('admin/user-registration-list', [AdminController::class, 'userRegistrationList'])->name('admin.userRegistrationList');
    Route::get('admin/user-registration-details', [AdminController::class, 'userRegistrationDetails'])->name('admin.user-registration-details');
    Route::post('/reset-password', [AdminController::class, 'resetPassword'])->name('user.resetPassword');


    Route::match(['get', 'post'], '/user-create-by-email',[AdminController::class, 'userCreateByEmail'])->name('admin.userCreateByEmail');

    Route::get('admin/filter-form', [AdminController::class, 'filterForm'])->name('admin.filterForm');

    Route::get('admin/master-reports', [AdminController::class, 'reportCards'])->name('admin.reportCards');

    Route::get('admin/st-sc-detail-form', [AdminController::class, 'StSCSchemeDetailsEntry'])->name('admin.StSCSchemeDetailsEntry');

    // Carousel Slider Management Routes
    Route::get('admin/sliders', [CarouselSliderController::class, 'index'])->name('admin.sliderList');
    Route::get('admin/sliders/create', [CarouselSliderController::class, 'create'])->name('admin.sliderCreate');
    Route::post('admin/sliders', [CarouselSliderController::class, 'store'])->name('admin.sliderStore');
    Route::get('admin/sliders/{carouselSlider}', [CarouselSliderController::class, 'show'])->name('admin.sliderShow');
    Route::get('admin/sliders/{carouselSlider}/edit', [CarouselSliderController::class, 'edit'])->name('admin.sliderEdit');
    Route::put('admin/sliders/{carouselSlider}', [CarouselSliderController::class, 'update'])->name('admin.sliderUpdate');
    Route::delete('admin/sliders/{carouselSlider}', [CarouselSliderController::class, 'destroy'])->name('admin.sliderDestroy');

    // Secure slider image serving
    Route::get('slider/{path}', [CarouselSliderController::class, 'showImage'])
        ->where('path', '.*')   // allow slashes in {path}
        ->name('slider.show');

    // About Us Management Routes
    Route::get('admin/about-us', [IntroductionController::class, 'index'])->name('admin.aboutUs');
    Route::post('admin/about-us', [IntroductionController::class, 'store'])->name('admin.aboutUsStore');

    // Ticket Price Management Routes
    Route::get('admin/ticket-prices', [TicketPriceController::class, 'index'])->name('admin.ticketPriceList');
    Route::post('admin/ticket-prices', [TicketPriceController::class, 'store'])->name('admin.ticketPriceStore');

    // Video Gallery Management Routes
    Route::get('admin/video-gallery', [YoutubeVideoGalleryController::class, 'index'])->name('admin.videoGalleryList');
    Route::get('admin/video-gallery/create', [YoutubeVideoGalleryController::class, 'create'])->name('admin.videoGalleryCreate');
    Route::post('admin/video-gallery', [YoutubeVideoGalleryController::class, 'store'])->name('admin.videoGalleryStore');
    Route::get('admin/video-gallery/{youtubeVideoGallery}', [YoutubeVideoGalleryController::class, 'show'])->name('admin.videoGalleryShow');
    Route::get('admin/video-gallery/{youtubeVideoGallery}/edit', [YoutubeVideoGalleryController::class, 'edit'])->name('admin.videoGalleryEdit');
    Route::put('admin/video-gallery/{youtubeVideoGallery}', [YoutubeVideoGalleryController::class, 'update'])->name('admin.videoGalleryUpdate');
    Route::delete('admin/video-gallery/{youtubeVideoGallery}', [YoutubeVideoGalleryController::class, 'destroy'])->name('admin.videoGalleryDestroy');
    Route::patch('admin/video-gallery/{youtubeVideoGallery}/toggle-status', [YoutubeVideoGalleryController::class, 'toggleStatus'])->name('admin.videoGalleryToggleStatus');

    // Biodata Management Routes
    Route::get('admin/biodata', [BiodataOfficerCuratorController::class, 'index'])->name('admin.biodataList');
    Route::get('admin/biodata/create', [BiodataOfficerCuratorController::class, 'create'])->name('admin.biodataCreate');
    Route::post('admin/biodata', [BiodataOfficerCuratorController::class, 'store'])->name('admin.biodataStore');
    Route::get('admin/biodata/{biodataOfficerCurator}', [BiodataOfficerCuratorController::class, 'show'])->name('admin.biodataShow');
    Route::get('admin/biodata/{biodataOfficerCurator}/edit', [BiodataOfficerCuratorController::class, 'edit'])->name('admin.biodataEdit');
    Route::put('admin/biodata/{biodataOfficerCurator}', [BiodataOfficerCuratorController::class, 'update'])->name('admin.biodataUpdate');
    Route::delete('admin/biodata/{biodataOfficerCurator}', [BiodataOfficerCuratorController::class, 'destroy'])->name('admin.biodataDestroy');

    // Secure biodata file serving
    Route::get('biodata/image/{path}', [BiodataOfficerCuratorController::class, 'showImage'])
        ->where('path', '.*')
        ->name('biodata.image');
    Route::get('biodata/file/{path}', [BiodataOfficerCuratorController::class, 'showFile'])
        ->where('path', '.*')
        ->name('biodata.file');

    // Director General's Message Management Routes
    Route::get('admin/director-message', [DirectorsMessageController::class, 'index'])->name('admin.directorMessageList');
    Route::post('admin/director-message', [DirectorsMessageController::class, 'store'])->name('admin.directorMessageStore');

    // Minister and Officers Content
    Route::get('/showCMProfile', [AdminController::class, 'show_cm_profile'])->name('showCMProfile');
    Route::get('/editCMProfile/{id}', [AdminController::class, 'edit_cm_profile'])->name('editCMProfile');
    Route::post('/saveCMProfile', [AdminController::class, 'save_cm_profile'])->name('saveCMProfile');
    Route::post('/saveNewCMProfile',[AdminController::class,'save_new_cm_profile'])->name('saveNewCMProfile');
    Route::post('/toggleProfileVisibility', [AdminController::class, 'toggleProfileVisibility'])->name('toggleProfileVisibility');

    // Participation
    Route::get('/participation-list', [PublicController::class, 'participation_list'])->name('public.participationList');
    Route::post('/participation/list-data', [PublicController::class, 'participation_listData'])->name('participation.listData');

});

Route::get('/file-profile-image/{filename}', function ($filename) {
    $fullPath = base64_decode($filename);

    if (!file_exists($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->name('file.profile.image');

Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions', 'CircleDepartmentDistrictRoleCheck'])->group(function () {
    // for department district circle users
    Route::get('admin/dashboard', [AdminController::class, 'dashDistrictDepartmentCircle'])->name('admin.dash');
});


Route::middleware(['AuthCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    Route::post('/profile-submit', [AdminController::class, 'profileSubmit'])->name('admin.profileSubmit');
    Route::get('get-officers-by-role/{role_id}', [AdminController::class, 'getOfficersByRole'])->name('admin.getOfficerByRole');;
    Route::get('/profile-update', [AdminController::class, 'force_profile_update'])->name('admin.profileUpdate');
    Route::get('auth/change-password', [AuthController::class, 'passwordChange'])->name('auth.passwordChange');
    Route::post('auth/update-password', [AuthController::class, 'updatePassword'])->name('auth.passwordUpdate');

});


// auth routes
Route::get('auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('auth/login-check', [AuthController::class, 'loginSubmit'])->name('auth.loginSubmit');
Route::get('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::get('auth/force-password-change', [AuthController::class, 'forcePassword'])->name('auth.forcePassword'); // not used
Route::get('/captcha-image', [CaptchaController::class, 'generateCaptcha']);



//Master data using ajax
Route::get('get-roles-by-userlevel', [CommonController::class, 'getRolesByUserLevel'])->name('cip.getUserRoleByLevel');
Route::get('get-officer-by-role', [CommonController::class, 'getOfficersByRole'])->name('cip.getOfficersByRole');

Route::get("file-download/{path?}",function($path){
    // dd($path);
    if (Storage::disk('custom_private')->exists(base64_decode($path))) {
        return Storage::disk('custom_private')->download(base64_decode($path));
    } else {
        return response()->json([
            'success' => false,
            'message' => 'File Not Found..'
        ], 400);
    }
});
//Route::get('/user-create-script', [UserCreationScriptController::class, 'userCreateScript']);
Route::get('/data-correct-script', [DataCorrectionController::class, 'DataCorrection']);
Route::get('/data-correct-hdaysA-script', [DataCorrectionController::class, 'DataCorrectionHundredDaysA']);
Route::get('/data-correct-hdaysB-script', [DataCorrectionController::class, 'DataCorrectionHundredDaysB']);
Route::get('/data-correct-popularservice-script', [DataCorrectionController::class, 'DataCorrectionPopularService']);

// lms - admin notification
Route::middleware(['AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions', 'AdminRoleCheck'])->group(function () {
Route::get('admin/add-notification', [NotificationController::class, 'add_notification'])->name('admin.addNotification');
Route::match(['get', 'post'], 'admin/view-notifications', [NotificationController::class, 'notifications_list'])->name('admin.viewNotifications');
    Route::post('admin/saveNotification', [NotificationController::class, 'save_notification'])->name('admin.saveNotification');

    Route::post('admin/fetch-notification-list', [NotificationController::class, 'fetch_notification_list'])->name('admin.fetchNotificationList');
    Route::get('admin/show-notification-details/{id}', [NotificationController::class, 'show_each_notification_details'])->name('admin.showNotificationDetails');
    Route::get('admin/download-file/{filename}', [NotificationController::class, 'download'])->name('admin.downloadFile');

    Route::post('admin/notifications/{id}/togglePublish', [NotificationController::class, 'toggleParentNotificationPublish'])->name('admin.toggleParentNotificationPublish');
    Route::post('admin/notifications/{notificationId}/children', [NotificationController::class, 'save_child_notification'])->name('admin.saveChildNotification');
    Route::post('/admin/notifications/toggle-publish/{id}', [NotificationController::class, 'toggleNotificationPublish'])->name('admin.toggleNotificationPublish');
    Route::post('/admin/notifications/details/{id}/delete', [NotificationController::class, 'deleteNotificationDetail'])->name('admin.notificationDetails.delete');
    Route::post('admin/notifications/details/{id}/update', [NotificationController::class, 'updateNotificationDetail'])->name('admin.notificationDetails.update');

});

Route::get('/custom-files/{path}', function ($path) {
    if (Storage::disk('custom_private')->exists($path)) {
        $fullPath = Storage::disk('custom_private')->path($path); // absolute file path
        $mime = mime_content_type($fullPath); // PHP function
        $file = Storage::disk('custom_private')->get($path);

        return Response::make($file, 200)
            ->header('Content-Type', $mime);
    }
    abort(404);
})->where('path', '.*');

/* Image Gallery */

 // Gallery form + listing
Route::match(['get', 'post'], 'admin/image-gallery', [ImageGalleryController::class, 'imageGallery'])
    ->name('admin.imageGallery');

// Secure image serving
Route::get('gallery/{path}', [ImageGalleryController::class, 'showImage'])
    ->where('path', '.*')   // allow slashes in {path}
    ->name('gallery.show');

Route::get('admin/gallery-list', [ImageGalleryController::class, 'imageGalleryList'])->name('gallery.list');
Route::get('admin/gallery-edit/{id}', [ImageGalleryController::class, 'edit'])->name('gallery.edit');
Route::post('admin/gallery-update/{id}', [ImageGalleryController::class, 'update'])->name('gallery.update');
Route::delete('admin/gallery-delete/{id}', [ImageGalleryController::class, 'destroy'])->name('gallery.delete');

// RTI Details + listing
Route::match(['get', 'post'], 'admin/rti-officer-details', [ImageGalleryController::class, 'rtiOfficerDetails'])
    ->name('admin.rtiOfficerDetails');

Route::get('admin/rti-detail-list', [ImageGalleryController::class, 'rtiDetailList'])->name('rti.list');

Route::get('get-subcategories/{id}', [NotificationController::class, 'getSubcategories']);
