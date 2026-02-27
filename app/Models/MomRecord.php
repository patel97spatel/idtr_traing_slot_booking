<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MomRecord extends Model
{
    protected $table = 'mom_records';

    protected $fillable = [
        'meeting_id',
        'uploaded_file',
        'voice_text',
        'generated_pdf',
        'status',
        'created_by'
    ];

    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }

    public function actionItems()
    {
        return $this->hasMany(MomActionItem::class, 'mom_id');
    }
}