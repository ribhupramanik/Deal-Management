<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Deal extends Model
{
    protected $fillable = [
        'invoice_raised_to',
        'invoice_raised_by',
        'bill_amount',
        'discounted_amount',
        'deal_maturity_date',
        'investment_risk_percentage',
        'bill_number',
        'company_profile',
        'exporter_turn_over_1',
        'exporter_turn_over_2',
        'upload_bill',
        'upload_cheque',
        'upload_exporter_profile',
        'upload_qr_code',
        'slug',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($deal) {
            $deal->slug = Str::slug($deal->invoice_raised_to . '-' . uniqid());
        });
    }

    public function user()
    {
        return $this->belongsTo(FrontUser::class, 'user_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'deal_id')->latest(); // gets latest payment
    }

    public function latestPayment()
    {
        return $this->hasOne(\App\Models\Payment::class, 'deal_id')->latestOfMany();
    }

}
