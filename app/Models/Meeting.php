<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = [
        'department_id',
        'meeting_name',
        'meeting_number',
        'meeting_date',
        'meeting_time',
        'meeting_link',
        'description',
        'created_by',
        'status'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mom()
    {
        return $this->hasOne(MomRecord::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'meeting_attendees', 'meeting_id', 'user_id')
                    ->withTimestamps(); 
    }

    public function memorandums()
    {
        return $this->hasMany(Memorandum::class);
    }
}