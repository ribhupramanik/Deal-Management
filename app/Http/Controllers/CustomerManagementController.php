<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FrontUser;
use App\Exports\CustomersExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CustomersImport;

class CustomerManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = FrontUser::query();

        // Keyword filter (first name, last name, email, phone)
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('fname', 'like', "%{$keyword}%")
                    ->orWhere('lname', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone_number', 'like', "%{$keyword}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('jdmea-admin.manage-customers', compact('users'));
    }
    public function show($id)
    {
        $user = FrontUser::findOrFail($id);
        return view('jdmea-admin.view-customer', compact('user'));
    }

    public function delete($id)
    {
        $user = FrontUser::findOrFail($id);
        $user->delete();

        return redirect()->route('customers.index')->with('message', 'User deleted successfully.');
    }

    public function toggleBlock($id)
    {
        $user = FrontUser::findOrFail($id);

        if ($user->status === 'inactive') {
            $user->status = 'active';
            $message = 'User unblocked successfully.';
        } else {
            $user->status = 'inactive';
            $message = 'User blocked successfully.';
        }

        $user->save();

        return redirect()->route('customers.index')->with('message', $message);
    }

    public function export(Request $request)
    {
        return Excel::download(new CustomersExport($request->all()), 'customers.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            Excel::import(new CustomersImport, $request->file('import_file'));

            return redirect()->route('customers.index')->with('message', 'Users imported successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['import_error' => 'Error importing file: ' . $e->getMessage()]);
        }
    }
}
