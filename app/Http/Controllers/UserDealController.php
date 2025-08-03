<?php

namespace App\Http\Controllers;
use App\Models\Deal;
use Illuminate\Http\Request;

class UserDealController extends Controller
{
    public function view(Request $request)
    {
        $query = Deal::query();

        $query->where('status', 'active');

        if ($request->filled('invoice_raised_to')) {
            $query->where('invoice_raised_to', 'like', '%' . $request->invoice_raised_to . '%');
        }

        if ($request->filled('bill_number')) {
            $query->where('bill_number', 'like', '%' . $request->bill_number . '%');
        }

        $deals = $query->orderBy('created_at', 'desc')->get();

        return view('safurns-html.html.deals', compact('deals'));
    }

    public function show($slug)
    {
        $deal = Deal::where('slug', $slug)->firstOrFail();
        return view('safurns-html.html.view_deal', compact('deal'));
    }

}
