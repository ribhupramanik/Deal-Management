<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

   public function showForgotForm()
    {
        return view('admin.auth.forgot_password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Admin user not found.']);
        }

        $otp = rand(100000, 999999);
        $user->otp = $otp;
        $user->save();

        // send OTP (via email or SMS)
        // Mail::to($user->email)->send(new AdminOtpMail($otp));

        return redirect()->route('admin.otp.verify.form', $user->id)
                         ->with('message', 'OTP sent successfully to your email.');
    }

    public function showOtpVerifyForm($id)
    {
        $user = User::findOrFail($id);
        return view('admin.auth.verify_otp', compact('user'));
    }

    public function verifyOtp(Request $request, $id)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $user = User::findOrFail($id);

        if ($user->otp == $request->otp) {
            $user->otp = null;
            $user->save();
            Session::put('reset_user_id', $user->id);
            return redirect()->route('admin.reset_password.form', $user->id);
        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }

    public function showResetForm($id)
    {
        if (Session::get('reset_user_id') != $id) {
            return redirect()->route('admin.forgot_password.form')->withErrors(['unauthorized' => 'Unauthorized access.']);
        }

        return view('admin.auth.reset_password', compact('id'));
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);
        $user->password = Hash::make($request->password);
        $user->save();

        Session::forget('reset_user_id');
        return redirect()->route('login')->with('message', 'Password reset successful.');
    }
}
