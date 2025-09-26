<?php

namespace App\Http\Middleware;

use App\Services\AESService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // return $next($request);
        if(!$request->session()->has('user_code'))
        {
            $aes = app(AESService::class);
            // Redirect to login with a message
            return redirect()->route('auth.logout', ['error' => $aes->encrypt('Your session has expired. Please log in again.')]);
        }
        return $next($request);
    }
}
