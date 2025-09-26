<?php


use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/event', function () {
    return 'All event records Route';
});

Route::middleware([ 'AuthCheck', 'ForceProfileUpdateCheck', 'ForcePasswordCheck', 'BlockDangerousHtmlTagsMiddleware', 'PreventOpenRedirectMiddleware', 'NoCacheHeaders', 'InvalidateStaleSession', 'TerminateOtherSessions'])->group(function () {
    Route::prefix('event')->group(function () {
        Route::get('/', function () { return 'All weeding out records Route'; });

        Route::get('/events-create', [EventController::class, 'event_create'])->name('event.eventCreate');
        Route::post('/events-store', [EventController::class, 'event_store'])->name('event.eventStore');
        Route::get('/events-list',                [EventController::class, 'event_list'])->name('event.eventList');
        Route::post('/events-list-data',          [EventController::class, 'event_list_data'])->name('event.eventListData');
        Route::get('/events/{id}',                [EventController::class, 'event_show'])->name('event.eventShow');
        Route::post('/events/{id}/toggle-delete', [EventController::class, 'event_toggle_delete'])->name('event.eventToggleDelete');
    });
});


Route::get('/events-index', [EventController::class, 'events_index'])->name('event.events.index');
