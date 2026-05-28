<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $table = 'batches';

    protected $fillable = [

        'institute_id',
        'training_program_id',
        'batch_name',
        'batch_start_date',
        'batch_end_date',
        'total_capacity',
        'reserve_quota_percent',
        'reserve_slots',
        'normal_slots',
        'booked_reserve_slots',
        'booked_normal_slots',
        'normal_booking_close',
        'reserve_booking_close',
        'status',
        'created_by'

    ];

}