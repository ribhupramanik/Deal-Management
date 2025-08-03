<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;

class MyDealController extends Controller
{
    public function index()
    {
        $userId = Auth::guard('front')->id();

        $payments = Payment::with('deal')
            ->where('user_id', $userId)
            ->where('status', 'Success')
            ->latest()
            ->get();

        return view('safurns-html.html.my-investment', compact('payments'));
    }
}
