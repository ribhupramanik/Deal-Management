<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'deal_id',
        'date',
        'type',
        'amount',
        'status',
        'invoice_raised_to',
    ];

    public function user()
    {
        return $this->belongsTo(FrontUser::class, 'user_id');
    }

    public function deal(){
        return $this->belongsTo(Deal::class,'deal_id');
    }
}
