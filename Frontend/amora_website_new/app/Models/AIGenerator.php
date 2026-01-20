<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIGenerator extends Model
{
    protected $fillable = [
        'user_id',
        'type', // lyric | music | image
        'input',
        'output'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
