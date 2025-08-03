<?php

namespace App\Http\Controllers\Front\Auth;

use App\Http\Controllers\Controller;
use App\Models\FrontUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('safurns-html.html.signup');
    }

    public function register(Request $request)
    {
        $request->validate([
            'fname' => 'required|string',
            'lname' => 'required|string',
            'email' => 'required|email|unique:front_users,email',
            'phone_number' => 'required|unique:front_users,phone_number',
            'password' => 'required|min:6',
        ]);


        $user = FrontUser::create([
            'fname' => $request->fname,
            'mname' => $request->mname,
            'lname' => $request->lname,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'otp' => '1234567',
            'status' => 'unverified',
        ]);

        Session::put('pending_user_id', $user->id);

        return redirect()->route('front.verify_otp.form');
        ;
    }
}
