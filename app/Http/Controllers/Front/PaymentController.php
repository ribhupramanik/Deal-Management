<?php

namespace App\Http\Controllers\Front;
use App\Models\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Deal;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        Payment::create([
            'user_id' => Auth::guard('front')->id(),
            'deal_id' => $request->deal_id,
            'invoice_raised_to' => $request->invoice_raised_to,
            'date' => now()->format('Y-m-d'),
            'type' => $request->type, // e.g. Online
            'amount' => $request->amount,
            'status' => 'Success',
        ]);
        $deal = Deal::find($request->deal_id);
        if ($deal) {
            $deal->status = 'booked';
            $deal->save();
        }

        return response()->json(['message' => 'Payment successful!']);
    }

    public function history()
    {
        $payments = Payment::where('user_id', Auth::guard('front')->id())->latest()->paginate(10);
        return view('safurns-html.html.payment_history', compact('payments'));
    }
}
