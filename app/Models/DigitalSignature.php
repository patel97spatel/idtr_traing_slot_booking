<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class DigitalSignature extends Model
{
    protected $fillable = [
        'mom_id',
        'user_id',
        'signature_reference',
        'signed_at',
        'approval_status'
    ];

    public function mom()
    {
        return $this->belongsTo(Mom::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}