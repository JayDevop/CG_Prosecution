<?php

use App\Http\Middleware\AdminRoleCheck;
use App\Http\Middleware\AuthCheck;
use App\Http\Middleware\BlockDangerousHtmlTagsMiddleware;
use App\Http\Middleware\CircleDepartmentDistrictRoleCheck;
use App\Http\Middleware\DepartmentRoleCheck;
use App\Http\Middleware\DistrictRoleCheck;
use App\Http\Middleware\ForcePasswordCheck;
use App\Http\Middleware\ForceProfileUpdateCheck;
use App\Http\Middleware\InvalidateStaleSession;
use App\Http\Middleware\NoCacheHeaders;
use App\Http\Middleware\PreventOpenRedirectMiddleware;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\TerminateOtherSessions;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(function () {
                require base_path('routes/hundredDaysRoute.php');
            });
            Route::middleware('web')->group(function () {
                require base_path('routes/departmentServiceRoute.php');
            });
            Route::middleware('web')->group(function () {
                require base_path('routes/reportRoute.php');
            });
            Route::middleware('web')->group(function () {
                require base_path('routes/weedingOutRecordsRoute.php');
            });
            Route::middleware('web')->group(function () {
                require base_path('routes/eventRoute.php');
            });

            // new routes for common auth
            Route::middleware('web')->group(function () {
                require base_path('routes/authRoute.php');
            });
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'ForcePasswordCheck' => ForcePasswordCheck::class,
            'AuthCheck' => AuthCheck::class,
            'ForceProfileUpdateCheck' => ForceProfileUpdateCheck::class,
            'BlockDangerousHtmlTagsMiddleware' => BlockDangerousHtmlTagsMiddleware::class,
            'PreventOpenRedirectMiddleware' => PreventOpenRedirectMiddleware::class,
            'NoCacheHeaders' => NoCacheHeaders::class,
            'InvalidateStaleSession' => InvalidateStaleSession::class,
            'TerminateOtherSessions' => TerminateOtherSessions::class,
            'AdminRoleCheck' => AdminRoleCheck::class,
            'DepartmentRoleCheck' => DepartmentRoleCheck::class,
            'DistrictRoleCheck' => DistrictRoleCheck::class,
            'CircleDepartmentDistrictRoleCheck' => CircleDepartmentDistrictRoleCheck::class,
            'CircleDepartmentRoleCheck' => CircleDepartmentDistrictRoleCheck::class,
            'SetLocale' => SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
