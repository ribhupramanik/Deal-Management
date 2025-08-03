<?php

namespace App\Exports;

use App\Models\Deal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Contracts\Support\Responsable;

class DealsExport implements FromCollection, WithHeadings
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
        $query = Deal::query();

        if (!empty($this->filters['bill_number'])) {
            $query->where('bill_number', 'like', '%' . $this->filters['bill_number'] . '%');
        }

        if (!empty($this->filters['bill_amount'])) {
            $query->where('bill_amount', $this->filters['bill_amount']);
        }

        return $query->select([
            'bill_number',
            'bill_amount',
            'discounted_amount',
            'invoice_raised_to',
            'invoice_raised_by',
            'deal_maturity_date',
            'investment_risk_percentage'
        ])->get();
    }

    public function headings(): array
    {
        return [
            'Bill Number',
            'Bill Amount',
            'Discounted Amount',
            'Invoice Raised To',
            'Invoice Raised By',
            'Deal Maturity Date',
            'Investment Risk %',
        ];
    }
}
