<?php

namespace App\Http\Controllers\Mom;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\Mom;
use App\Models\User;

class MomController extends Controller
{
    // public function index(Request $request)
    // {
    //     $meeting_list = Meeting::all();
    //     $meeting_id = $request->get('meeting_id');

    //     $mom_meta = collect(); // default empty collection

    //     if ($meeting_id) {
    //         // get the meeting
    //         $meeting = Meeting::find($meeting_id);

    //         if ($meeting) {
    //             // get existing MOM for this meeting
    //             $mom_meta = Mom::where('meet_id', $meeting_id)->get();
    //         }
    //     } else {
    //         $meeting = null;
    //     }

    //     return view('mom.index', compact('meeting_list', 'meeting_id', 'mom_meta', 'meeting'));
    // }

public function index(Request $request)
{
    $meeting_id = $request->meeting_id;

    $meeting_list = Meeting::all();

    $meeting = null;
    $attendees = [];

    if ($meeting_id) {

        $meeting = Meeting::find($meeting_id);

        if ($meeting && !empty($meeting->attendees)) {

            // Handle both array and string safely
            $ids = is_array($meeting->attendees)
                    ? $meeting->attendees
                    : explode(',', $meeting->attendees);

            $attendees = User::whereIn('id', $ids)
                            ->pluck('user_name', 'id');
        }
    }

    $mom_meta = Mom::where('meet_id', $meeting_id)->get();

    return view('mom.index', compact(
        'meeting_list',
        'meeting_id',
        'meeting',
        'mom_meta',
        'attendees'
    ));
}

    public function saveMom(Request $request)
    {
        $request->validate([
            'meet_id' => 'required|exists:meeting_info,id',
            'mom_up_file' => 'required|file|max:1024000',
            'mom_user' => 'required|array',
        ]);

        $fileName = null;
        if ($request->hasFile('mom_up_file')) {
            $file = $request->file('mom_up_file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/mom'), $fileName);
        }

        foreach ($request->mom_user as $attendee) {
            Mom::create([
                'meet_id' => $request->meet_id,
                'meta_key' => 'memorandum', // or whatever key
                'meta_value' => $fileName,
                'attendee' => $attendee,
            ]);
        }

        return redirect()->route('mom.index', ['meeting_id' => $request->meet_id])
                         ->with('success', 'MOM saved successfully!');
    }

    public function updateMom(Request $request)
    {
        $request->validate([
            'meet_id' => 'required|exists:meeting_info,id',
            'mom_update_user' => 'required|array',
        ]);

        $mom_meta = Mom::where('meet_id', $request->meet_id)->get();

        if ($request->hasFile('mom_update_file')) {
            $file = $request->file('mom_update_file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/mom'), $fileName);

            // Update all selected attendees
            foreach ($request->mom_update_user as $attendee) {
                Mom::updateOrCreate(
                    ['meet_id' => $request->meet_id, 'attendee' => $attendee],
                    ['meta_value' => $fileName]
                );
            }
        }

        // Update MOM description / extracts
        if ($request->extract_content) {
            foreach ($request->extract_content as $mom_id => $comment) {
                $mom = Mom::find($mom_id);
                if ($mom) {
                    $mom->comment = $comment;
                    $mom->save();
                }
            }
        }

        return redirect()->route('mom.index', ['meeting_id' => $request->meet_id])
                         ->with('success', 'MOM updated successfully!');
    }

    public function load_mom_section()
{
    $meeting_id = $this->input->post('meeting_id');

    $data['meeting_id'] = $meeting_id;
    $data['selected_meeting'] = $this->Meeting_model->get_meeting($meeting_id);
    $data['mom_meta'] = $this->Meeting_model->get_mom_meta($meeting_id);
    $data['user_list'] = $this->Meeting_model->get_attendees($meeting_id);
    $data['all_users'] = $this->Meeting_model->get_all_users();

    $this->load->view('meeting/mom_section', $data);
}
}