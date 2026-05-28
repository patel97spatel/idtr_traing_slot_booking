<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingProgram extends Model
{
    use HasFactory;

    protected $table = 'training_programs';

    protected $fillable = [

        'program_name',
        'program_code',
        'duration_days',
        'reserve_quota_percent',
        'frequency_days',
        'status'

    ];

}