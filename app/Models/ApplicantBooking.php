<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantBooking extends Model
{
    use HasFactory;

    protected $table = 'applicant_bookings';

    protected $fillable = [

        'booking_number',
        'batch_id',
        'institute_id',
        'training_program_id',
        'applicant_name',
        'mobile',
        'dl_number',
        'dl_expiry_date',
        'quota_type',
        'booking_status',
        'rejection_reason',
        'qr_code',
        'pdf_path',
        'booked_at',
        'verified_at',
        'verified_by'

    ];

}