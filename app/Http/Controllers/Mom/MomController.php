<?php

namespace App\Http\Controllers\Mom;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\MomRecord;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;


class MomController extends Controller
{

    public function index(Request $request)
    {
        $meetings = Meeting::all();

        $meeting = null;
        $attendees = collect();

        if ($request->meeting_id) {

            $meeting = Meeting::find($request->meeting_id);

            $attendees = DB::table('meeting_attendees')
                ->join('users', 'users.id', '=', 'meeting_attendees.user_id')
                ->where('meeting_attendees.meeting_id', $meeting->id)
                ->select('users.id', 'users.name')
                ->get();
        }

       // print_r($meeting->id);
        //exit();

        $momRecords = MomRecord::with('meeting')->latest()->get();

        return view('mom.index', compact(
            'meetings',
            'meeting',
            'momRecords',
            'attendees'
        ));
    }

    public function getAttendees($meeting_id)
    {
        $attendees = DB::table('meeting_attendees')
            ->join('users', 'users.id', '=', 'meeting_attendees.user_id')
            ->where('meeting_attendees.meeting_id', $meeting_id)
            ->select('users.id', 'users.name')
            ->get();

        return response()->json($attendees);
    }

    public function store(Request $request)
    {
        $request->validate([
            'meeting_id' => 'required'
        ]);

        $fileName = null;

        if ($request->hasFile('uploaded_file')) {
            $file = $request->file('uploaded_file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
        }

        MomRecord::updateOrCreate(
            ['meeting_id' => $request->meeting_id],
            [
                'uploaded_file' => $fileName ? 'uploads/'.$fileName : null,
                'voice_text' => $request->voice_text,
                'created_by' => Auth::id(),
                'status' => 'submitted'
            ]
        );

        // return redirect()->back()->with('success','MOM Saved Successfully');
        return redirect()->route('mom.index')
        ->with('success','MOM Saved Successfully');
        }

   
    //     public function generateAndSend(Request $request)
    // {
    //     $mom = MomRecord::with('meeting')->findOrFail($request->mom_id);

    //     $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
    //         'mom.pdf',
    //         compact('mom')
    //     );

    //     $fileName = 'mom_'.$mom->id.'_'.time().'.pdf';
    //     $pdf->save(public_path('uploads/'.$fileName));

    //     $mom->generated_pdf = 'uploads/'.$fileName;
    //     $mom->save();

    //     if ($request->attendees) {

    //         foreach ($request->attendees as $userId) {

    //             $user = User::find($userId);

    //             Mail::raw('Please find attached MOM PDF.', function ($message) use ($user, $fileName) {
    //                 $message->to($user->email)
    //                         ->subject('Meeting MOM')
    //                         ->attach(public_path('uploads/'.$fileName));
    //             });
    //         }
    //     }

    //     return response()->json([
    //         'success' => true
    //     ]);
    // }

 

public function generateAndSend(Request $request)
{
    $mom = MomRecord::with('meeting')
            ->findOrFail($request->mom_id);

    // ✅ Generate PDF
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'mom.pdf',
        compact('mom')
    );

    $fileName = 'mom_'.$mom->id.'_'.time().'.pdf';
    $filePath = 'uploads/'.$fileName;

    $pdf->save(public_path($filePath));

    $mom->generated_pdf = $filePath;
    $mom->status = 'submitted';
    $mom->save();

    // ✅ If attendees selected
    if ($request->attendees) {

        foreach ($request->attendees as $userId) {

            $user = User::find($userId);

            // ✅ Send Mail
            // Mail::raw('Please find attached MOM PDF.', function ($message) use ($user, $filePath) {
            //     $message->to($user->email)
            //             ->subject('Meeting MOM')
            //             ->attach(public_path($filePath));
            // });

            // ✅ Update mom_send = 1
            DB::table('meeting_attendees')
                ->where('meeting_id', $mom->meeting_id)
                ->where('user_id', $userId)
                ->update([
                    'mom_send' => 1,
                    'updated_at' => now()
                ]);
        }
    }

    return response()->json([
        'success' => true
    ]);
}

    public function view($id)
    {
        $mom = MomRecord::with('meeting')->findOrFail($id);
        return view('mom.view', compact('mom'));
    }

    public function edit($id)
    {
        $mom = MomRecord::findOrFail($id);

        if ($mom->created_at->diffInDays(now()) > 3) {
            return redirect()->route('mom.index')
                ->with('error','Edit allowed only within 3 days');
        }

        return view('mom.edit', compact('mom'));
    }


    public function update(Request $request, $id)
    {
        $mom = MomRecord::findOrFail($id);

        if ($mom->created_at->diffInDays(now()) > 3) {
            return redirect()->route('mom.index')
                ->with('error','Edit period expired');
        }

        if ($request->hasFile('uploaded_file')) {
            $file = $request->file('uploaded_file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $mom->uploaded_file = 'uploads/'.$fileName;
        }

        $mom->voice_text = $request->voice_text;
        $mom->save();

        return redirect()->route('mom.index')
            ->with('success','MOM Updated Successfully');
    }

    public function delete($id)
    {
        $mom = MomRecord::findOrFail($id);

        if ($mom->generated_pdf && file_exists(public_path($mom->generated_pdf))) {
            unlink(public_path($mom->generated_pdf));
        }

        $mom->delete();

        return redirect()->route('mom.index')
            ->with('success','MOM Deleted Successfully');
    }




}