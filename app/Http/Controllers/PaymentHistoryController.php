<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('user', 'deal')->latest();

        if ($request->filled('fname')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('fname', 'like', '%' . $request->fname . '%');
            });
        }

        if ($request->filled('deal_id')) {
            $query->where('deal_id', $request->deal_id);
        }

        if ($request->filled('invoice_raised_to')) {
            $query->where('invoice_raised_to', 'like', '%' . $request->invoice_raised_to . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }


        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $payments = $query->paginate(20);

        return view('jdmea-admin.payment_history', compact('payments'));
    }
}
