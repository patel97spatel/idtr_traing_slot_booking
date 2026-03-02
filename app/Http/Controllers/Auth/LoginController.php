<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    // CAPTCHA IMAGE
    public function generateCaptcha()
    {
        $randomString = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 6);

        session(['captcha_code' => $randomString]);

        $image = imagecreate(120, 40);
        $bg = imagecolorallocate($image, 255, 255, 255);
        $textColor = imagecolorallocate($image, 0, 0, 0);

        imagestring($image, 5, 22, 10, $randomString, $textColor);

        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        imagedestroy($image);

        return response($imageData)->header('Content-Type', 'image/png');
    }

    // LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'captcha'  => 'required'
        ]);

        // ✅ Captcha Check
        if (
            !session()->has('captcha_code') ||
            strtoupper(trim($request->captcha)) !== strtoupper(session('captcha_code'))
        ) {
            return back()->with('error', 'Invalid Captcha');
        }

        $loginInput = $request->username;

        $user = \App\Models\User::where('email', $loginInput)
                                    ->orWhere('user_code', $loginInput)
                                    ->orWhere('name', $loginInput)
                                    ->first();

        if ($user && \Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {

            if ($user->status != 1) {
                return back()->with('error', 'Your account is inactive.');
            }

            Auth::login($user);

            $loginId = DB::table('user_login_logs')->insertGetId([
                'user_id'    => $user->id,
                'login_time' => now(),
                'ip_address' => $request->ip(),
            ]);

            session(['LOGINID' => $loginId]);

             if ($user->role === 'attendee') {
             return redirect()->route('meetings.index');
           }
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    // LOGOUT
    public function logout()
    {
        $loginId = session('LOGINID');

        if ($loginId) {
            DB::table('user_login_logs')
                ->where('id', $loginId)
                ->update([
                    'logout_time' => now()
                ]);
        }

        Auth::logout();
        session()->flush();

        return redirect()->route('login');
    }
}