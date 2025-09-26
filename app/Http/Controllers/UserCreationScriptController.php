<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class UserCreationScriptController extends Controller
{
  public function userCreateScript()
{
    $users = DB::table('master_state_office_mail')
        ->leftJoin('tbl_users', 'tbl_users.email', '=', 'master_state_office_mail.office_mail')
        ->whereNull('tbl_users.email')
        ->whereNotNull('master_state_office_mail.office_mail')
        ->select('master_state_office_mail.office_mail')
        ->get();

    $fixedPrefix = 'GGC000';

    foreach ($users as $user) {
        $email = $user->office_mail;
        $password_plain = explode('@', $email)[0] . '@2025';
        $salt = Str::random(6);
        $encryptedPassword = $this->encryptAES($password_plain, $salt);

        // First insert the user without user_code
        $userId = DB::table('tbl_users')->insertGetId([
            'email'     => $email,
            'password'  => $encryptedPassword,
            'salt'      => $salt,
            'created_datetime' => now(),
        ]);

        // Generate user_code using the user_id
        $userCode = $fixedPrefix . $userId;

        // Update the inserted record with the generated user_code
        DB::table('tbl_users')
            ->where('user_id', $userId)
            ->update(['user_code' => $userCode]);

        echo "उपयोगकर्ता आईडी: {$userCode}, पासवर्ड: {$password_plain} सफलतापूर्वक बनाया गया।\n";
    }

    echo "✅ सभी उपयोगकर्ताओं को सफलतापूर्वक बनाया गया।\n";
}

// Reuse your AES encryption
private function encryptAES($data, $key)
{
    $cipher = "AES-256-CBC";
    $iv = random_bytes(openssl_cipher_iv_length($cipher));
    $encrypted = openssl_encrypt($data, $cipher, $key, 0, $iv);
    return base64_encode($encrypted . '::' . $iv);
}
}
