<?php

namespace App\Exports;

use App\Models\FrontUser;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CustomersExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
     protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = FrontUser::query();

        if (!empty($this->filters['keyword'])) {
            $query->where(function ($q) {
                $q->where('fname', 'like', '%' . $this->filters['keyword'] . '%')
                    ->orWhere('lname', 'like', '%' . $this->filters['keyword'] . '%')
                    ->orWhere('email', 'like', '%' . $this->filters['keyword'] . '%')
                    ->orWhere('phone_number', 'like', '%' . $this->filters['keyword'] . '%');
            });
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['from_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['from_date']);
        }

        if (!empty($this->filters['to_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['to_date']);
        }

        return $query->select('id', 'fname', 'lname', 'email', 'phone_number', 'status', 'created_at')->get();
    }

    public function headings(): array
    {
        return ['ID', 'First Name', 'Last Name', 'Email', 'Phone Number', 'Status', 'Created At'];
    }
}
