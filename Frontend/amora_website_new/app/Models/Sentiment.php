<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sentiment extends Model
{
    protected $fillable = [
        'user_id',
        'lyrics',
        'result', // positive | neutral | negative
        'score'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
