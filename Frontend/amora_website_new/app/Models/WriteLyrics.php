<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WriteLyrics extends Model
{
    protected $fillable = [
        'user_id',
        'prompt',
        'generated_lyrics'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
