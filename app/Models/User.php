<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'role',
        'department_id',
        'designation',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected static function boot()
{
    parent::boot();

    static::creating(function ($user) {
        // temporary value (avoid null issues)
        $user->user_code = '00';
    });

    static::created(function ($user) {
        $user->user_code = str_pad($user->id, 2, '0', STR_PAD_LEFT);
        $user->saveQuietly(); // prevents event loop
    });
}
    // ======================
    // Relationships
    // ======================

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function meetings()
    {
        return $this->belongsToMany(Meeting::class, 'meeting_attendees');
    }

    public function signatures()
    {
        return $this->hasMany(DigitalSignature::class);
    }

    public function users()
{
    return $this->belongsToMany(User::class, 'meeting_attendees', 'meeting_id', 'user_id');
}
}