@extends('layouts.app')

@section('title','Institutes')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">Institutes</h4>

        <a href="{{ route('institutes.create') }}"
        class="btn btn-success ms-auto">
            Add Institute
        </a>

    </div>


    <div class="card-body">

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($institutes as $institute)
                <tr>
                    <td>{{ $institute->id }}</td>
                    <td>{{ $institute->institute_name }}</td>
                    <td>{{ $institute->institute_code }}</td>
                    <td>{{ $institute->location }}</td>
                    <td>
                        {{ $institute->status == 1 ? 'Active' : 'Inactive' }}
                    </td>
                    <td>
                        <a href="{{ route('institutes.edit',$institute->id) }}"
                           class="btn btn-sm btn-warning">
                           Edit
                        </a>

                         <!-- Delete Button -->
                        <form action="{{ route('institutes.destroy',$institute->id) }}"
                            method="POST"
                            style="display:inline-block;"
                            onsubmit="return confirm('Are you sure want to delete?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>

@endsection
