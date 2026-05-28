<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\TrainingProgram;
use App\Models\Batch;
use App\Models\ApplicantBooking;

class DashboardController extends Controller
{
    public function index()
    {
        $totalInstitutes = Institute::count();
        $totalPrograms = TrainingProgram::count();
        $totalBatches = Batch::count();
        $totalBookings = ApplicantBooking::count();

        return view('admin.dashboard', compact(
            'totalInstitutes',
            'totalPrograms',
            'totalBatches',
            'totalBookings'
        ));
    }
}
