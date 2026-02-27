<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memorandum extends Model
{

    protected $table = 'memorandums';
    protected $fillable = [
        'meeting_id',
        'memo_no',
        'subject',
        'file_path'
    ];

    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }
}