<?php

namespace App\Http\Controllers\Front\Auth;
use App\Models\FrontUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('safurns-html.html.forgot_password_email');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = FrontUser::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email not found']);
        }

        $otp = rand(1000, 9999);
        $user->otp = $otp;
        $user->save();

        // Store user id in session

        return redirect()->route('front.forgot_password.verify_otp_forgot.form', ['id' => $user->id]);
    }


    public function showResetForm($id)
    {
        $user = FrontUser::find($id);
        if (!$user) {
            return redirect()->route('front.forgot_password.form')->withErrors(['error' => 'Invalid or expired link']);
        }

        return view('safurns-html.html.reset_password', compact('id'));
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user = FrontUser::find($id);

        if (!$user) {
            return redirect()->route('front.forgot_password.form')->withErrors(['error' => 'Session expired']);
        }

        $user->password = Hash::make($request->password);
        $user->otp = null;
        $user->save();

        Session::forget('reset_user_id');

        if (Auth::guard('front')->check() && Auth::guard('front')->id() == $user->id) {
            Auth::guard('front')->logout();
            Session::invalidate(); // invalidate the session
            Session::regenerateToken(); // regenerate CSRF token
        }

        return redirect()->route('front.login.view')->with('success', 'Password updated successfully!');
    }

}
