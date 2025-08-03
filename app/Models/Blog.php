<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = ['title', 'description', 'image', 'created_by', 'status'];


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
