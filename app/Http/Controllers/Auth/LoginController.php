<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SHOW LOGIN PAGE
    |--------------------------------------------------------------------------
    */
    public function showLogin()
    {
        return view('auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | CAPTCHA IMAGE
    |--------------------------------------------------------------------------
    */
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

        return response($imageData)
            ->header('Content-Type', 'image/png');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'captcha' => 'required'
        ]);

        /*
        |--------------------------------------------------------------------------
        | CAPTCHA CHECK
        |--------------------------------------------------------------------------
        */
        if (
            !session()->has('captcha_code') ||
            strtoupper(trim($request->captcha)) !== strtoupper(session('captcha_code'))
        ) {
            return back()->with('error', 'Invalid Captcha');
        }

        /*
        |--------------------------------------------------------------------------
        | FIND USER
        |--------------------------------------------------------------------------
        */
        $loginInput = $request->username;

        $user = \App\Models\User::where('email', $loginInput)
                    ->orWhere('name', $loginInput)
                    ->first();

        /*
        |--------------------------------------------------------------------------
        | PASSWORD CHECK
        |--------------------------------------------------------------------------
        */
        if ($user && Hash::check($request->password, $user->password)) {

            /*
            |--------------------------------------------------------------------------
            | STATUS CHECK
            |--------------------------------------------------------------------------
            */
            if ($user->status != 1) {

                return back()->with('error', 'Your account is inactive.');
            }

            /*
            |--------------------------------------------------------------------------
            | LOGIN USER
            |--------------------------------------------------------------------------
            */
            Auth::login($user);

            /*
            |--------------------------------------------------------------------------
            | ROLE WISE REDIRECT
            |--------------------------------------------------------------------------
            */
            if ($user->role == 'admin') {

                return redirect()->route('admin.dashboard');
            }

            if ($user->role == 'institute') {

                return redirect()->route('institute.dashboard');
            }

            /*
            |--------------------------------------------------------------------------
            | DEFAULT REDIRECT
            |--------------------------------------------------------------------------
            */
            return redirect()->route('login');
        }

        return back()->with('error', 'Invalid Credentials');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout()
    {
        Auth::logout();

        session()->flush();

        return redirect()->route('login');
    }
}