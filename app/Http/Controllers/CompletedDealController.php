<?php

namespace App\Http\Controllers;
use App\Models\Deal;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;

class CompletedDealController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $deals = Deal::with([
            'latestPayment.user'
        ])
            ->whereIn('status', ['booked', 'completed'])
            ->whereDate('deal_maturity_date', '<=', $today)
            ->latest()
            ->get();

        return view('jdmea-admin.manage_completed_deals', compact('deals'));
    }
    public function markPaid(Request $request)
    {
        $deal = Deal::findOrFail($request->deal_id);
        $payment = Payment::findOrFail($request->payment_id);

        // Update payment and deal
        $payment->in_out = 'in';
        $payment->save();

        $deal->status = 'completed';
        $deal->save();

        return response()->json(['message' => 'Payment marked as complete and deal updated to completed.']);
    }

    public function exportPdf($id)
    {
        $deal = Deal::with('latestPayment.user')->findOrFail($id);

        $html = '
        <h2 style="text-align:center;">Deal Invoice #' . $deal->id . '</h2>
        <table width="100%" border="1" cellspacing="0" cellpadding="8">
            <tr><th align="left">User Name</th><td>' . ($deal->latestPayment->user->fname ?? 'N/A') . '</td></tr>
            <tr><th align="left">Bill Amount</th><td>₹' . $deal->bill_amount . '</td></tr>
            <tr><th align="left">Discounted Amount</th><td>₹' . $deal->discounted_amount . '</td></tr>
            <tr><th align="left">Invoice Raised To</th><td>' . $deal->invoice_raised_to . '</td></tr>
            <tr><th align="left">Purchase Date</th><td>' . Carbon::parse($deal->latestPayment->date)->format('d M Y') . '</td></tr>
            <tr><th align="left">Deal Maturity Date</th><td>' . Carbon::parse($deal->deal_maturity_date)->format('d M Y') . '</td></tr>
            <tr><th align="left">Status</th><td>' . ucfirst($deal->status) . '</td></tr>
        </table>
    ';

        $pdf = Pdf::loadHTML($html);

        return $pdf->download('deal_invoice_' . $deal->id . '.pdf');
    }

    public function view($id)
    {
        $deal = Deal::with(['latestPayment.user'])->findOrFail($id);

        return view('jdmea-admin.view_completed_deals', compact('deal'));
    }

}
