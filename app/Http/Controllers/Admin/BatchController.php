<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Batch;
use App\Models\Institute;
use App\Models\TrainingProgram;
use Carbon\Carbon;

class BatchController extends Controller
{
    public function index()
    {
        $batches = Batch::with('institute','trainingProgram')
            ->orderBy('id', 'asc')
            ->get();

        return view('batches.index', compact('batches'));
    }

    public function create()
    {
        $institutes = Institute::where('status',1)->get();

        $programs = TrainingProgram::where('status',1)->get();

        return view(
            'batches.create',
            compact('institutes','programs')
        );
    }

    public function getBatchDate($institute_id)
    {
        $lastBatch = Batch::where('institute_id', $institute_id)
            ->latest('batch_start_date')
            ->first();

        if ($lastBatch) {

            $nextDate = Carbon::parse($lastBatch->batch_start_date)
                ->addDays(7)
                ->format('Y-m-d');

            return response()->json([
                'exists' => true,
                'date'   => $nextDate
            ]);
        }

        return response()->json([
            'exists' => false
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([

            'institute_id'        => 'required',
            'training_program_id' => 'required',
            'batch_name'          => 'required',
            'batch_start_date'    => 'required|date',
            'total_capacity'      => 'required|numeric|min:1',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Training Program
        |--------------------------------------------------------------------------
        */

        $program = TrainingProgram::findOrFail(
            $request->training_program_id
        );

        /*
        |--------------------------------------------------------------------------
        | Start Date
        |--------------------------------------------------------------------------
        */

        $startDate = Carbon::parse(
            $request->batch_start_date
        );

        /*
        |--------------------------------------------------------------------------
        | End Date
        |--------------------------------------------------------------------------
        */

        $endDate = $startDate->copy()
            ->addDays($program->duration_days);

        /*
        |--------------------------------------------------------------------------
        | Slot Calculation
        |--------------------------------------------------------------------------
        */

        $reservePercent = $program->reserve_quota_percent;

        $reserveSlots = floor(
            ($request->total_capacity * $reservePercent) / 100
        );

        $normalSlots = $request->total_capacity - $reserveSlots;

        /*
        |--------------------------------------------------------------------------
        | Booking Close
        |--------------------------------------------------------------------------
        */

        $normalBookingClose = $startDate->copy()->subDay();

        $reserveBookingClose = $startDate->copy()->subDay();

        /*
        |--------------------------------------------------------------------------
        | Create Batch
        |--------------------------------------------------------------------------
        */

        Batch::create([

            'institute_id'          => $request->institute_id,

            'training_program_id'   => $request->training_program_id,

            'batch_name'            => $request->batch_name,

            'batch_start_date'      => $startDate,

            'batch_end_date'        => $endDate,

            'total_capacity'        => $request->total_capacity,

            'reserve_quota_percent' => $reservePercent,

            'reserve_slots'         => $reserveSlots,

            'normal_slots'          => $normalSlots,

            'booked_reserve_slots'  => 0,

            'booked_normal_slots'   => 0,

            'normal_booking_close'  => $normalBookingClose,

            'reserve_booking_close' => $reserveBookingClose,

            'status'                => 'open',

            'created_by'            => auth()->id(),

        ]);

        return redirect()
            ->route('batches.index')
            ->with('success', 'Batch Created Successfully');
    }

    public function edit($id)
    {
        $batch = Batch::findOrFail($id);

        $institutes = Institute::where('status',1)->get();

        $programs = TrainingProgram::where('status',1)->get();

        return view(
            'batches.edit',
            compact(
                'batch',
                'institutes',
                'programs'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([

            'institute_id'        => 'required',
            'training_program_id' => 'required',
            'batch_name'          => 'required',
            'total_capacity'      => 'required|numeric|min:1',

        ]);

        $batch = Batch::findOrFail($id);

        $program = TrainingProgram::findOrFail(
            $request->training_program_id
        );

        /*
        |--------------------------------------------------------------------------
        | Recalculate Slots
        |--------------------------------------------------------------------------
        */

        $reservePercent = $program->reserve_quota_percent;

        $reserveSlots = floor(
            ($request->total_capacity * $reservePercent) / 100
        );

        $normalSlots = $request->total_capacity - $reserveSlots;

        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */

        $batch->update([

            'institute_id'          => $request->institute_id,

            'training_program_id'   => $request->training_program_id,

            'batch_name'            => $request->batch_name,

            'total_capacity'        => $request->total_capacity,

            'reserve_quota_percent' => $reservePercent,

            'reserve_slots'         => $reserveSlots,

            'normal_slots'          => $normalSlots,

        ]);

        return redirect()
            ->route('batches.index')
            ->with('success', 'Batch Updated Successfully');
    }

    public function destroy($id)
    {
        $batch = Batch::findOrFail($id);

        $batch->delete();

        return redirect()
            ->route('batches.index')
            ->with('success', 'Batch Deleted Successfully');
    }
}