<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;

class ForceProfileUpdateCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    // Skip check for user_level 1, 2, 3
    $user = DB::selectOne('SELECT u.role_id FROM tbl_users u WHERE u.user_id = ?', [session('user_id')]);

    if (in_array($user->role_id, [1, 2, 3])) {
        return $next($request); // Bypass profile update check
    }
    return $next($request);
}

}
