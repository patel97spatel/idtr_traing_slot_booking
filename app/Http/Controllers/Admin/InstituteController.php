<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Institute;

class InstituteController extends Controller
{
    // public function index()
    // {
    //     // $institutes = Institute::latest()->get();
    //     $institutes = Institute::orderBy('id', 'ASC')->get();
    //     return view('institutes.index', compact('institutes'));
    // }

    public function index(Request $request)
{
    $search = $request->search;

    $institutes = Institute::when($search, function ($query, $search) {

        $query->where('institute_name', 'LIKE', "%{$search}%")
              ->orWhere('location', 'LIKE', "%{$search}%");

    })
    ->orderBy('id', 'ASC')
    ->paginate(5);

    return view('institutes.index', compact('institutes', 'search'));
}

    public function create()
    {
        return view('institutes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'institute_name' => 'required',
        ]);

        Institute::create($request->all());

        return redirect()->route('institutes.index')
            ->with('success', 'Institute Created Successfully');
    }

    public function edit($id)
    {
        $institute = Institute::findOrFail($id);

        return view('institutes.edit', compact('institute'));
    }

    public function update(Request $request, $id)
    {
        $institute = Institute::findOrFail($id);

        $institute->update($request->all());

        return redirect()->route('institutes.index')
            ->with('success', 'Institute Updated Successfully');
    }

    public function destroy($id)
    {
        Institute::findOrFail($id)->delete();

        return redirect()->route('institutes.index')
            ->with('success', 'Institute Deleted Successfully');
    }
}
