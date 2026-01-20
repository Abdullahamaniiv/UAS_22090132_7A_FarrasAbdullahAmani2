<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'package',
        'amount',
        'status' // pending | paid | failed
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
