<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminProfile extends Model
{
    protected $fillable = [
        'user_id',
        'department',
        'last_login_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
