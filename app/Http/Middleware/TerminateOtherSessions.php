<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\tbl_users;
use App\Services\AESService;

class TerminateOtherSessions
{
    public function handle($request, Closure $next)
    {
        if (session()->has('user_id')) {
            $user = tbl_users::find(session('user_id'));

            if ($user && $user->session_id !== session()->getId()) {
                session()->invalidate();
                session()->regenerateToken();

                $aes = app(AESService::class);
                return redirect()->route('auth.logout', [
                    'error' => $aes->encrypt('Your session was logged out due to a new login from another device.'),
                ]);
            }
        }

        return $next($request);
    }
}
