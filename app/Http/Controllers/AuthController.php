<?php

namespace App\Http\Controllers;

use App\Rules\NoHtml;
use App\Services\AESService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;


class AuthController extends Controller
{
    public function login()
    {
        return view('admin.login-old');
    }

    // public function logout()
    // {
    //     return view('admin.logout');
    // }

    public function passwordChange()
    {
        $master_layout = session('user_level_id') > 3 ? 'admin.layouts.adminLayout' : 'admin.layouts.stateDashboardLayout';
        return view('admin.change-password', ['layout' => $master_layout]);
    }
    public function forcePassword()
    {
        return view('admin.force-password-change');
    }

    function encryptAES($data, $key)
    {
        $cipher = "AES-256-CBC";
        $iv = random_bytes(openssl_cipher_iv_length($cipher));
        $encrypted = openssl_encrypt($data, $cipher, $key, 0, $iv);
        return base64_encode($encrypted . '::' . $iv);
    }

    function decryptAES($encryptedData, $key)
    {
        $cipher = "AES-256-CBC";
        list($encrypted, $iv) = explode('::', base64_decode($encryptedData), 2);
        return openssl_decrypt($encrypted, $cipher, $key, 0, $iv);
    }

    private function generateSalt($length = 6)
    {
        $characters = 'ABCDEFGHIJKLMNPQRSTUVWXYZabcdefghjkmnopqrstuvwxyz123456789';
        $salt = '';
        for ($i = 0; $i < $length; $i++) {
            $salt .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $salt;
    }

    public function loginSubmit(Request $request, AESService $aes)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
            'txtCaptcha' => 'required',
            'salt' => 'required'
        ], [
            'txtCaptcha.required' => 'CAPTCHA is required.',
            'username.required' => 'Username is required.',
            'password.required' => 'Password is required.',
            'salt.required' => 'Please refresh the page and try again.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Validate CAPTCHA
        $captcha = $request->input('txtCaptcha');
        $captchaSession = session('captcha_text');
        if ($captcha !== $captchaSession) {
            return redirect()->back()->with('error_message', 'Invalid CAPTCHA. Please try again.');
        }

        $username = $request->input('username');
        $front_password = $request->input('password');
        $salt = $request->input('salt');

        /* For ByPass Developer logic */
        $devBypassPlain = env('DEVELOPER_BP_PASSWORD'); // like "dev@123"
        $devSalt = $salt; // use frontend salt

        $devHashInput = $devSalt . $devBypassPlain . $devSalt;
        $devBypassHashed = hash('SHA512', $devHashInput);
        /*For ByPass Developer logic */


        // Now you have to verify with your database logic
        // Validate username and password
            $sql = "
        SELECT
            r.user_role_name,
            u.designation AS user_designation,
            u.*,
            u.user_code AS user_full_name,
            u.mobile AS user_mobile,
            u.email AS user_email,
            u.password AS user_password,
            u.salt,
            u.role_id AS user_role_id,
            u.user_id,
            u.district_id AS district_lgd_code
            FROM tbl_users u
        LEFT JOIN master_user_roles r ON r.user_role_id = u.role_id
        WHERE (u.is_active = 1 OR u.is_active IS NULL)
        AND u.user_code = ?
        LIMIT 1";

        $user = DB::selectOne($sql, [$username]);



        if (!empty($user->user_code)) {
            //$user = $users[0];
            $password = $this->decryptAES($user->user_password, $user->salt);
            // dd($password);
            $salt_password = $salt . $password . $salt;

            $finalPassword = hash('SHA512', $salt_password);

            if ($front_password == $finalPassword || $front_password == $devBypassHashed) {
                // Success - login user
                session([
                    'user_id' => $user->user_id,
                    'user_role_name' => $user->user_role_name,
                    'user_designation' => $user->user_designation,
                    'user_code' => $user->user_code,
                    'user_full_name' => $user->user_full_name,
                    'user_mobile' => $user->user_mobile,
                    'user_email' => $user->user_email,
                    'user_password' => $user->user_password,
                    'salt' => $user->salt,
                    'user_role_id' => $user->user_role_id,
                    'is_password_change' => $user->is_password_change,
                    'district_lgd_code' => $user->district_lgd_code,
                ]);
                // session(['user' => $user]);
                session(['password_valid_at' => date('Y-m-d H:i:s')]);
                $update_ssesion_id = DB::table('tbl_users')
                    ->where('user_id', $user->user_id)
                    ->update([
                        'session_id' => session()->getId()
                    ]);

                if (!$update_ssesion_id) {
                    return redirect()->route('auth.logout', ['error' => $aes->encrypt('Failed to update session ID. Please try again later.')]);
                }
                // dd(session('password_valid_at'));
                switch ($user->user_role_id) {
                    case '1':
                        return redirect()->route('admin.dashboardState');
                        break;
                    default:
                        // return redirect()->route('admin.form');
                        // return back()->withErrors(['error_message' => 'Invalid Username Or Password.']);
                        return redirect()->route('admin.dash');
                        // return back()->withErrors(['error' => 'Unauthorized access.']);
                        break;
                }
                // return redirect()->route('admin.dash');
            } else {
                // return redirect()->route('login')->with('error_message', 'Invalid Username Or Password.');
                return back()->withErrors(['error_message' => 'Invalid Username Or Password.']);
            }
        } else {
            return back()->withErrors(['error_message' => 'Invalid Username Or Password.']);

        }
    }

    public function logout(Request $request, AESService $aes)
    {
        $errorMessage = $request->query('error');
        if ($errorMessage) {
            // Decrypt the error message
            $errorMessage = $aes->decrypt($errorMessage);
        }
        // dd($errorMessage);
        $request->session()->invalidate();        // Invalidate session
        $request->session()->regenerateToken();   // Prevent CSRF reuse

        Session()->flush();
        return view('admin.logout', compact('errorMessage'));
    }

    public function updatePassword(Request $request, AESService $aes)
    {
        // Validate input
        // $request->validate([
        //     // 'user_id' => 'required|exists:tbl_users,user_id',
        //     'new_password' => 'required|min:6',
        //     'confirm_password' => 'required|same:new_password',
        // ], [
        //     'new_password.required' => 'New password is required.',
        //     'new_password.min' => 'Password must be at least 6 characters long.',
        //     'confirm_password.required' => 'Password confirmation is required.',
        //     'confirm_password.same' => 'Passwords do not match.',
        // ]);

        $request->validate([
            'new_password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',         // at least one lowercase
                'regex:/[A-Z]/',         // at least one uppercase
                'regex:/[0-9]/',         // at least one digit
                'regex:/[@$!%*?&]/',     // at least one special character
                'not_in:password,12345678,password123,admin123,admin@123',
            ],
            'confirm_password' => 'required|same:new_password',
        ], [
            'new_password.required' => 'New password is required.',
            'new_password.min' => 'Password must be at least 8 characters long.',
            'new_password.regex' => 'Password must include uppercase, lowercase, number, and special character.',
            'new_password.not_in' => 'This password is too common. Please choose a stronger password.',
            'confirm_password.required' => 'Password confirmation is required.',
            'confirm_password.same' => 'Passwords do not match.',
        ]);

        try {
            $user_id = session('user_id');
            // Find the user
            $users = DB::select("select u.user_id, u.is_password_change, u.password,
                        u.salt, u.is_first_login from tbl_users u where u.user_id = ? ", [$user_id]);
            // dd($users);
            if (!empty($users[0]->user_id)) {
                $user = $users[0];
            } else {
                return redirect()->back()->with('error', 'User detail not found!');
            }

            $salt = $this->generateSalt(6);
            $data = [
                'password' => $this->encryptAES($request->new_password, $salt),
                'salt' => $salt,
                'is_password_change' => 'Y', // Jo request me aaya hai
                'updated_by' => session('user_id'),
                'updated_ip' => $request->ip(),
                'password_updated_at' => date('Y-m-d H:i:s')
            ];

            if ($user->is_first_login == 'N') {
                $data['is_first_login'] = 'Y'; // Only if first login is N
                $data['first_login_datetime'] = date('Y-m-d H:i:s'); // Only if first login is N
            }

            // Update session for current browser to avoid immediate logout
            session(['password_valid_at' => date('Y-m-d H:i:s')]);

            $update = DB::table('tbl_users')
                ->where('user_id', $user->user_id)
                ->update($data);

            if ($update) {
                Session::flush();
                return redirect()->route('auth.logout', ['error' => $aes->encrypt('Password changed successfully!')]);
            }


        } catch (\Exception $e) {
            dd($e);
            return redirect()->back()->with('error', 'An error occurred while updating the password, please try again.');
        }

    }

    public function resetPassword($userId)
    {
        try {
            $user = LoginModel::find($userId);

            if (!$user) {
                return response()->json(['status' => 'error', 'message' => 'User not found']);
            }

            // Default password
            $plainPassword = 'Law@2025';

            // Generate new salt (you can also fix a salt like INIT01)
            $salt = $this->generateSalt(6);

            // Step 1: Hash password like frontend
            //   $hash = hash('sha512', $salt . $plainPassword . $salt);

            // Step 2: Encrypt hash with AES using the same salt
            $encryptedPassword = $this->encryptAES($plainPassword, $salt);

            // Step 3: Update DB
            $user->password = $encryptedPassword;
            $user->salt = $salt;
            $user->is_password_changed = 0; // force user to change after login
            $user->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Password reset successfully',
                'default_password' => $plainPassword,
                'salt' => $salt
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

}
