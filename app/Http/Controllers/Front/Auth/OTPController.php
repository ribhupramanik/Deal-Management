<?php

namespace App\Http\Controllers\Front\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FrontUser;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
class OTPController extends Controller
{
    public function showOtpForm()
    {
        return view('safurns-html.html.otp');
    }
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required',
        ]);

        $userId = Session::get('pending_user_id');
        $user = FrontUser::find($userId);

        if (!$user) {
            return redirect()->route('front.login.view')->withErrors(['otp' => 'Session expired. Please login again.']);
        }

        if ($user->otp === $request->otp) {
            // OTP matched, login and clear session
            $user->update([
                'status' => 'active',
                'otp' => null,
            ]);
            Auth::guard('front')->login($user);
            Session::forget('pending_user_id');
            return redirect('/')->with('success', 'OTP verified successfully!');
        } else {
            return back()->withErrors(['otp' => 'Invalid OTP.']);
        }
    }

    public function showForgotOtpForm($id)
    {
        return view('safurns-html.html.otp_forgot', compact('id'));
    }

    public function verifyForgotOtp(Request $request, $id)
    {
        $request->validate(['otp' => 'required']);

        $user = FrontUser::find($id);

        if (!$user || $user->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid OTP.']);
        }

        $user->update(['otp' => null]);

        // redirect to reset form with user id as parameter
        return redirect()->route('front.reset_password.form', ['id' => $user->id]);
    }


}
