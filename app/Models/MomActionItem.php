<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MomActionItem extends Model
{
    protected $table = 'mom_action_items';

    protected $fillable = [
        'mom_id',
        'description',
        'assigned_to',
        'comment',
        'status'
    ];

    public function mom()
    {
        return $this->belongsTo(MomRecord::class, 'mom_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}