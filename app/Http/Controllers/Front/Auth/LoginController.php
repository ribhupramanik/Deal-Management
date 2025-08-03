<?php

namespace App\Http\Controllers\Front\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\FrontUser;
class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('safurns-html.html.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('phone_number', 'password');

        $user = FrontUser::where('phone_number', $credentials['phone_number'])->first();

        if (!$user || !\Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['phone_number' => 'Invalid credentials']);
        }

        if ($user->status === 'unverified') {
            // Store user ID in session for OTP verification
            \Session::put('pending_user_id', $user->id);
            return redirect()->route('front.verify_otp.form')->with('message', 'Please verify your OTP to activate your account.');
        }

        if ($user->status === 'inactive') {
            return back()->withErrors(['phone_number' => 'Your account is inactive. Please contact support.']);
        }

        Auth::guard('front')->login($user);
        return redirect()->intended('/');

    }

    public function logout()
    {
        Auth::guard('front')->logout();
        return redirect('/front/login');
    }
}
