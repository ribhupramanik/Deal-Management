<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FrontUser;
use Carbon\Carbon;

class FrontUserController extends Controller
{
    public function edit($id)
    {
        $user = FrontUser::findOrFail($id);
        return view('safurns-html.html.edit_profile', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fname' => 'required|string|max:255',
            'mname' => 'nullable|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:front_users,email,' . $id,
            'phone_number' => 'required|string|max:20',
            'dob' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'country' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = FrontUser::findOrFail($id);
        $user->fname = $request->fname;
        $user->mname = $request->mname;
        $user->lname = $request->lname;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;
        if ($request->filled('dob')) {
            try {
                $user->dob = Carbon::parse($request->dob)->format('Y-m-d');
            } catch (\Exception $e) {
                return back()->withErrors(['dob' => 'Invalid date format.']);
            }
        }
        $user->gender = $request->gender;
        $user->country = $request->country;
        $user->state = $request->state;
        $user->city = $request->city;

        // Profile picture upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profile_pictures'), $filename);
            $user->profile_picture = $filename;
        }

        $user->save();
        if ($request->has('redirect_to_bank')) {
            return redirect()->route('front.profile.bank.view', $user->id);
        }

        return redirect()->back()->with('message', 'Profile updated successfully!');
    }

    public function editBankDetails($id)
    {
        $user = FrontUser::findOrFail($id);
        return view('safurns-html.html.edit-profile-bank_details', compact('user'));
    }

    public function updateBankDetails(Request $request, $id)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_holder_name' => 'required|string|max:255',
            'account_number' => [
                'required',
                'string',
                'confirmed',
                'max:30',
                'min:10', // at least 10 digits
            ],
            'ifsc_code' => 'required|string|confirmed|max:20',
        ]);

        $user = FrontUser::findOrFail($id);
        $user->bank_name = $request->bank_name;
        $user->account_holder_name = $request->account_holder_name;
        $user->account_number = $request->account_number;
        $user->ifsc_code = $request->ifsc_code;
        $user->save();

        return redirect()->back()->with('message', 'Bank details updated successfully!');
    }

    public function checkEmail(Request $request)
    {
        $exists = FrontUser::where('email', $request->email)
            ->where('id', '!=', $request->user_id)
            ->exists();

        return response()->json(!$exists); // true if valid
    }
}
