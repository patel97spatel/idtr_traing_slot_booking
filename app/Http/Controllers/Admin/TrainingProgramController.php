<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrainingProgram;

class TrainingProgramController extends Controller
{
    public function index()
    {
        $programs = TrainingProgram::latest()->get();

        return view('training-programs.index', compact('programs'));
    }

    public function create()
    {
        return view('training-programs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_name' => 'required',
            'duration_days' => 'required',
        ]);

        TrainingProgram::create($request->all());

        return redirect()->route('training-programs.index')
            ->with('success', 'Program Created Successfully');
    }

    public function edit($id)
    {
        $program = TrainingProgram::findOrFail($id);

        return view('training-programs.edit', compact('program'));
    }

    public function update(Request $request, $id)
    {
        $program = TrainingProgram::findOrFail($id);

        $program->update($request->all());

        return redirect()->route('training-programs.index')
            ->with('success', 'Program Updated Successfully');
    }

    public function destroy($id)
    {
        TrainingProgram::findOrFail($id)->delete();

        return redirect()->route('training-programs.index')
            ->with('success', 'Program Deleted Successfully');
    }
}
