<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminRoleCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 2 - admin, 3 - state, 4 - circle, 5 - district, 6 - department
        if(!$request->session()->has('user_role_id'))
        {
             //dd("admin user. This is a test message.");
            return response()->view('unauthorized', ['error' => 'Unauthorized access.']);
        }
        return $next($request);
    }
}
