<?php

namespace App\Http\Controllers\Meeting;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Memorandum;
use Illuminate\Support\Facades\Storage;

class MeetingController extends Controller
{
    // public function index()
    // {
    //     $meetings = Meeting::with('users')
    //         ->orderBy('meeting_date', 'desc')
    //         ->get();


    //     $users = User::where('status', 1)->orderBy('name')->get();

    //     return view('meetings.index', compact('meetings', 'users'));
    // }

//     public function index(Request $request)
// {
//     if ($request->ajax()) {
//         // DataTables AJAX request ke liye JSON return
//         $meetings = Meeting::with('users')
//             ->orderBy('meeting_date', 'desc')
//             ->get();

//         return datatables()->of($meetings)
//             ->addIndexColumn()
//             ->addColumn('meeting_name', fn($row) => $row->meeting_name)
//             ->addColumn('meeting_date', fn($row) => \Carbon\Carbon::parse($row->meeting_date)->format('d-m-Y'))
//             ->addColumn('attendees', function ($row) {
//                 return $row->users->pluck('name')->implode(', ') ?: 'N/A';
//             })
//             ->addColumn('actions', function ($row) {
//                 return '
//                     <a href="' . route('meetings.show', $row->id) . '" class="btn btn-info btn-sm" title="View"><i class="bi bi-eye"></i></a>
//                     <a href="' . route('meetings.edit', $row->id) . '" class="btn btn-primary btn-sm edit-btn" title="Edit"><i class="bi bi-pencil-square"></i></a>
//                     <form action="' . route('meetings.destroy', $row->id) . '" method="POST" style="display:inline">
//                         ' . csrf_field() . method_field('DELETE') . '
//                         <button type="submit" class="btn btn-danger btn-sm delete-btn" title="Delete"><i class="bi bi-trash"></i></button>
//                     </form>
//                     <a href="' . route('meetings.pdf', $row->id) . '" class="btn btn-secondary btn-sm" title="PDF"><i class="bi bi-file-earmark-pdf"></i></a>
//                 ';
//             })
//             ->rawColumns(['actions'])
//             ->make(true);
//     }

//     // Normal page load
//     $users = User::where('status', 1)->orderBy('name')->get();

//     $lastMeeting = Meeting::lockForUpdate()->latest('id')->first();
//     $nextNumber = $lastMeeting && preg_match('/MTG(\d+)/', $lastMeeting->meeting_number, $match)
//         ? 'MTG' . str_pad($match[1] + 1, 3, '0', STR_PAD_LEFT)
//         : 'MTG001';

//     return view('meetings.index', compact('users', 'nextNumber'));
// }

public function index(Request $request)
{
    if ($request->ajax()) {

        $user = auth()->user();

        if ($user->role === 'super_admin') {

            $meetings = Meeting::with('users')
                ->orderBy('meeting_date', 'desc')
                ->get();

        } else {

            $meetings = Meeting::with('users')
                ->whereHas('users', function ($query) use ($user) {
                    $query->where('users.id', $user->id);
                })
                ->orderBy('meeting_date', 'desc')
                ->get();
        }

        return datatables()->of($meetings)
            ->addIndexColumn()
            ->addColumn('meeting_name', fn($row) => $row->meeting_name ?? '-')
            ->addColumn('meeting_date', fn($row) => \Carbon\Carbon::parse($row->meeting_date)->format('d-m-Y'))
            ->addColumn('attendees', fn($row) => $row->users->pluck('name')->implode(', ') ?: 'N/A')

            ->addColumn('actions', function ($row) {

                $viewUrl = route('meetings.show', $row->id);
                $editUrl = route('meetings.edit', $row->id);
                $deleteUrl = route('meetings.destroy', $row->id);
                $pdfUrl = route('meetings.pdf', $row->id);
                $inactiveUrl = route('meetings.inactive', $row->id);

                $viewBtn = '
                    <a href="#" class="btn btn-info btn-sm view-btn" 
                    data-bs-toggle="modal" 
                    data-bs-target="#meetingModal" 
                    data-action="view" 
                    data-url="' . $viewUrl . '" title="View">
                        <i class="bi bi-eye"></i>
                    </a>
                ';

                if (auth()->user()->role === 'super_admin') {

                    $editBtn = '
                        <a href="#" class="btn btn-primary btn-sm edit-btn" 
                        data-bs-toggle="modal" 
                        data-bs-target="#meetingModal" 
                        data-action="edit" 
                        data-url="' . $editUrl . '" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    ';

                    $deleteBtn = '
                        <form action="' . $deleteUrl . '" method="POST" style="display:inline">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger btn-sm delete-btn">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    ';

                    $pdfBtn = '
                        <a href="' . $pdfUrl . '" class="btn btn-secondary btn-sm">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                    ';

                    // Show Inactive button only if status = 1
                    $inactiveBtn = '';

                    if ($row->status == 1) {
                        $inactiveBtn = '
                            <button type="button" 
                                class="btn btn-dark btn-sm inactive-btn"
                                data-url="' . $inactiveUrl . '">
                                Inactive
                            </button>
                        ';
                    } else {
                        $inactiveBtn = '<span class="badge bg-secondary">Inactive</span>';
                    }

                    return $viewBtn . $editBtn . $deleteBtn . $pdfBtn . $inactiveBtn;
                }

                return $viewBtn;
            })

            ->rawColumns(['actions'])
            ->make(true);
    }

    return view('meetings.index');
}

public function inactive($id)
{
    if (auth()->user()->role !== 'super_admin') {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $meeting = Meeting::findOrFail($id);
    $meeting->status = 0;
    $meeting->save();

    return response()->json([
        'success' => true,
        'message' => 'Meeting marked as inactive successfully.'
    ]);
}
    public function indexBACKUP(Request $request)
    {
        if ($request->ajax()) {
            $meetings = Meeting::with('users')
                ->orderBy('meeting_date', 'desc')
                ->get();

            return datatables()->of($meetings)
                ->addIndexColumn()
                ->addColumn('meeting_name', fn($row) => $row->meeting_name ?? '-')
                ->addColumn('meeting_date', fn($row) => \Carbon\Carbon::parse($row->meeting_date)->format('d-m-Y'))
                ->addColumn('attendees', fn($row) => $row->users->pluck('name')->implode(', ') ?: 'N/A')
           ->addColumn('actions', function ($row) {
                    $viewUrl = route('meetings.show', $row->id);
                    $editUrl = route('meetings.edit', $row->id);

                    return '
                        <a href="#" class="btn btn-info btn-sm view-btn" 
                        data-bs-toggle="modal" 
                        data-bs-target="#meetingModal" 
                        data-action="view" 
                        data-url="' . $viewUrl . '" title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="#" class="btn btn-primary btn-sm edit-btn" 
                        data-bs-toggle="modal" 
                        data-bs-target="#meetingModal" 
                        data-action="edit" 
                        data-url="' . $editUrl . '" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="' . route('meetings.destroy', $row->id) . '" method="POST" style="display:inline">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger btn-sm delete-btn" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        <a href="' . route('meetings.pdf', $row->id) . '" class="btn btn-secondary btn-sm" title="PDF">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                    ';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        // Normal page load
        $users = User::where('status', 1)->orderBy('name')->get();

        $lastMeeting = Meeting::lockForUpdate()->latest('id')->first();
        $nextNumber = $lastMeeting && preg_match('/MTG(\d+)/', $lastMeeting->meeting_number, $match)
            ? 'MTG' . str_pad($match[1] + 1, 3, '0', STR_PAD_LEFT)
            : 'MTG001';

        return view('meetings.index', compact('users', 'nextNumber'));
    }

    // public function show($id)
    // {
    //     $meeting = Meeting::with(['users','memorandums'])->findOrFail($id);
    //     $users = User::where('status', 1)->orderBy('name')->get();
    //     return view('meetings.view', compact('meeting', 'users'));
    // }

    public function show($id)
    {
        $meeting = Meeting::with(['users','memorandums'])->findOrFail($id);

        return view('meetings.view', compact('meeting'));
    }



 
    public function create()
    {
        //$users = User::where('status', 1)->get();
        // Fetch active users (status = 1 as per your earlier code)
         $users = User::where('status', 1)->orderBy('name')->get();

        $lastMeeting = Meeting::lockForUpdate()->latest('id')->first();

        if ($lastMeeting && preg_match('/MTG(\d+)/', $lastMeeting->meeting_number, $match)) {
        $nextNumber = 'MTG' . str_pad($match[1] + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = 'MTG001';
        }

        return view('meetings.create', compact('users', 'nextNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'meeting_name'         => 'required|string|max:100',
            'meeting_date'         => 'required|date',
            'meeting_time'         => 'required',
            'attendees'            => 'required|array',
            'memorandum_subject.*' => 'nullable|string|max:255',
            'memorandum_file.*'    => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        DB::beginTransaction();

        try {
            $lastMeeting = Meeting::lockForUpdate()->latest('id')->first();

            if ($lastMeeting && preg_match('/MTG(\d+)/', $lastMeeting->meeting_number, $match)) {
                $newNumber = (int)$match[1] + 1;
            } else {
                $newNumber = 1;
            }

            $meetingNumber = 'MTG' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

            $meeting = Meeting::create([
                'meeting_name'   => $request->meeting_name,
                'department_id'  => auth()->user()->department_id ?? null,
                'meeting_number' => $meetingNumber,
                'meeting_date'   => $request->meeting_date,
                'meeting_time'   => $request->meeting_time,
                'meeting_link'   => $request->meeting_link,
                'description'    => $request->description,
                'created_by'     => auth()->id(),
                'status'         => 'draft',
            ]);

            $meeting->users()->sync($request->attendees);

            // Store memorandums
            if ($request->filled('memorandum_subject')) {
                foreach ($request->memorandum_subject as $index => $subject) {
                    if (trim($subject) === '') continue;

                    $filePath = null;

                    if ($request->hasFile("memorandum_file.$index")) {
                        $file = $request->file("memorandum_file.$index");

                        $destinationPath = public_path('uploads/images/memorandum');
                        if (!file_exists($destinationPath)) {
                            mkdir($destinationPath, 0755, true);
                        }

                        $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                        $file->move($destinationPath, $fileName);

                        $filePath = 'uploads/images/memorandum/' . $fileName;
                    }

                    Memorandum::create([
                        'meeting_id' => $meeting->id,
                        'memo_no'    => $request->memorandum_no[$index] ?? null,
                        'subject'    => $subject,
                        'file_path'  => $filePath,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('meetings.index')
                ->with('success', 'Meeting created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

   

    // public function edit($id)
    // {
    //     $meeting = Meeting::with('users')->findOrFail($id);
    //     $users = User::where('status', 1)->get();

    //     return view('meetings.edit', compact('meeting', 'users'));
    // }
    public function edit($id)
{
    $meeting = Meeting::with('users', 'memorandums')->findOrFail($id);
    $users = User::where('status', 1)->orderBy('name')->get();

    if (request()->ajax()) {
        return view('meetings.edit', compact('meeting', 'users'))->render();
    }

    return view('meetings.edit', compact('meeting', 'users'));
}

    public function update(Request $request, $id)
    {
        $meeting = Meeting::with('memorandums')->findOrFail($id);

        $request->validate([
            'meeting_name'         => 'required|string|max:100',
            'meeting_date'         => 'required|date',
            'meeting_time'         => 'required',
            'attendees'            => 'required|array',
            'memorandum_subject.*' => 'nullable|string|max:255',
            'memorandum_file.*'    => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        DB::beginTransaction();

        try {
            $meeting->update([
                'meeting_name' => $request->meeting_name,
                'meeting_date' => $request->meeting_date,
                'meeting_time' => $request->meeting_time,
                'meeting_link' => $request->meeting_link,
                'description'  => $request->description,
            ]);

            $meeting->users()->sync($request->attendees);

            // Delete old memorandums & files
            foreach ($meeting->memorandums as $memo) {
                if ($memo->file_path && file_exists(public_path($memo->file_path))) {
                    @unlink(public_path($memo->file_path));
                }
                $memo->delete();
            }

            // Add new memorandums
            if ($request->filled('memorandum_subject')) {
                foreach ($request->memorandum_subject as $index => $subject) {
                    if (trim($subject) === '') continue;

                    $filePath = null;

                    if ($request->hasFile("memorandum_file.$index")) {
                        $file = $request->file("memorandum_file.$index");

                        $destinationPath = public_path('uploads/images/memorandum');
                        if (!file_exists($destinationPath)) {
                            mkdir($destinationPath, 0755, true);
                        }

                        $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                        $file->move($destinationPath, $fileName);

                        $filePath = 'uploads/images/memorandum/' . $fileName;
                    }

                    Memorandum::create([
                        'meeting_id' => $meeting->id,
                        'memo_no'    => $request->memorandum_no[$index] ?? null,
                        'subject'    => $subject,
                        'file_path'  => $filePath,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('meetings.index')
                ->with('success', 'Meeting updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        $meeting = Meeting::with('memorandums')->findOrFail($id);

        DB::beginTransaction();

        try {
            foreach ($meeting->memorandums as $memo) {
                if ($memo->file_path && file_exists(public_path($memo->file_path))) {
                    @unlink(public_path($memo->file_path));
                }
                $memo->delete();
            }

            $meeting->users()->detach();
            $meeting->delete();

            DB::commit();

            return redirect()->route('meetings.index')
                ->with('success', 'Meeting deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function generatePdf($id)
    {
        $meeting = Meeting::with(['users', 'memorandums'])->findOrFail($id);

        $pdf = Pdf::loadView('meetings.pdf', compact('meeting'));

        $fileName = $meeting->meeting_number . '_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }

}