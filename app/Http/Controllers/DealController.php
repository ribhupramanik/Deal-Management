<?php

namespace App\Http\Controllers;
use App\Models\Deal;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
class DealController extends Controller
{

    public function deals_view(Request $request)
    {
        $query = Deal::query();

        if ($request->filled('bill_number')) {
            $query->where('bill_number', 'like', '%' . $request->bill_number . '%');
        }

        if ($request->filled('bill_amount')) {
            $query->where('bill_amount', $request->bill_amount);
        }

        $deals = $query->orderBy('created_at', 'desc')->get();

        return view('jdmea-admin.deals.deals_home', compact('deals'));
    }

    public function create()
    {
        return view('jdmea-admin.deals.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_raised_to' => 'required|string',
            'invoice_raised_by' => 'required|string',
            'bill_amount' => 'required|numeric',
            'discounted_amount' => 'required|numeric',
            'deal_maturity_date' => 'required|date',
            'investment_risk_percentage' => 'required|string',
            'bill_number' => 'required|string',
            'company_profile' => 'required|string',
            'exporter_turn_over_1' => 'required|string',
            'exporter_turn_over_2' => 'required|string',
            'upload_bill' => 'required|file',
            'upload_cheque' => 'required|file',
            'upload_exporter_profile' => 'required|file',
            'upload_qr_code' => 'required|file',
        ]);

        foreach (['upload_bill', 'upload_cheque', 'upload_exporter_profile', 'upload_qr_code'] as $field) {
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)->store('uploads', 'public');
            }
        }

        Deal::create($validated);
        Alert::toast('<span style="font-size: 18px;">Deal added successfully!</span>', 'success');
        return redirect()->route('deals_view');
    }

    public function edit($id)
    {
        $deal = Deal::findOrFail($id);
        return view('jdmea-admin.deals.edit', compact('deal'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'bill_number' => 'required|string',
            'bill_amount' => 'required|numeric',
            'invoice_raised_to' => 'required|string',
            'invoice_raised_by' => 'required|string',
            'deal_maturity_date' => 'required|date',
            'exporter_turn_over_1' => 'required|string',
            'exporter_turn_over_2' => 'required|string',
            'company_profile' => 'required|string',
            'discounted_amount' => 'nullable|numeric',
            'investment_risk_percentage' => 'nullable|string',
            'upload_bill' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'upload_cheque' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'upload_exporter_profile' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'upload_qr_code' => 'nullable|file|mimes:jpg,png|max:1024',
        ]);

        $deal = Deal::findOrFail($id);

        // Handle file uploads
        $fileFields = [
            'upload_bill' => 'bills',
            'upload_cheque' => 'cheques',
            'upload_exporter_profile' => 'exporter_profiles',
            'upload_qr_code' => 'qr_codes',
        ];

        foreach ($fileFields as $field => $folder) {
            if ($request->hasFile($field)) {
                // Optionally: delete the old file
                if ($deal->$field) {
                    \Storage::disk('public')->delete($deal->$field);
                }
                $file = $request->file($field);
                $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $validated[$field] = $file->storeAs("uploads/{$folder}", $filename, 'public');
            } else {
                // If no new file uploaded, keep the old path
                $validated[$field] = $deal->$field;
            }
        }

        $deal->update($validated);
        Alert::toast('<span style="font-size: 18px;">Deal Updated successfully!</span>', 'success');
        return redirect()->route('deals_view');
    }

    public function destroy($id)
    {
        $deal = Deal::findOrFail($id);
        $deal->delete();
        Alert::success('Deleted!', 'Deal has been deleted successfully.');
        return redirect()->route('deals_view');
    }

    public function view($id)
    {
        $deal = Deal::findOrFail($id);
        return view('jdmea-admin.deals.view_deal', compact('deal'));
    }
}
