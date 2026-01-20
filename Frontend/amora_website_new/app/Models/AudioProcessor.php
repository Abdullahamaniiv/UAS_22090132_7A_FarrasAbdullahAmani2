<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AudioProcessor extends Model
{
    protected $fillable = [
        'user_id',
        'file_name',
        'process_type', // vocal_remover | stem_separator
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
