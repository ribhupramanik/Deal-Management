<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class FrontUser extends Authenticatable
{
    use Notifiable;

    protected $table = 'front_users';

    protected $fillable = [
        'fname',
        'mname',
        'lname',
        'email',
        'password',
        'phone_number',
        'otp',
        'status',
        'bank_name',
        'account_holder_name',
        'account_number',
        'ifsc_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}