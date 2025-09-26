<?php

namespace App\Http\Middleware;



use Closure;
use App\Models\tbl_users;
use App\Services\AESService;

// 'password_updated_at' => date('Y-m-d H:i:s')
// user table pe update karna hai password and password_updated_at column ko after password change
// session(['password_valid_at' => date('Y-m-d H:i:s')]);
// add above session after login and after password change
// for Insufficient Session Expiration
class InvalidateStaleSession
{
    public function handle($request, Closure $next)
    {
        if (session()->has('user_id')) {
            $user = tbl_users::find(session('user_id'));

            if ($user) {
                $validAtRaw = session('password_valid_at');
                $validAtTime = null;
                $passwordUpdatedAt = null;

                try {
                    $validAtTime = $validAtRaw
                        ? new \DateTime(is_object($validAtRaw) ? $validAtRaw->toDateTimeString() : $validAtRaw)
                        : null;

                    $passwordUpdatedAt = $user->password_updated_at
                        ? new \DateTime($user->password_updated_at)
                        : null;
                } catch (\Exception $e) {
                    $validAtTime = null;
                }

                if ($passwordUpdatedAt && (!$validAtTime || $validAtTime < $passwordUpdatedAt)) {
                    session()->invalidate();
                    session()->regenerateToken();

                    $aes = app(AESService::class);
                    return redirect()->route('auth.logout', [
                        'error' => $aes->encrypt('Your session has expired. Please log in again.'),
                    ]);
                }
            }
        }

        return $next($request);
    }
}
