@extends('layouts.app')

@section('title','Training Programs')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">Training Programs</h4>

        <a href="{{ route('training-programs.create') }}"
        class="btn btn-success ms-auto">
            Add Program
        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Program</th>
                    <th>Duration</th>
                    <th>Reserve %</th>
                    <th>Frequency</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($programs as $program)
                <tr>
                    <td>{{ $program->id }}</td>
                    <td>{{ $program->program_name }}</td>
                    <td>{{ $program->duration_days }}</td>
                    <td>{{ $program->reserve_quota_percent }}</td>
                    <td>{{ $program->frequency_days }}</td>
                    <td class="d-flex gap-1">

                        <a href="{{ route('training-programs.edit', $program->id) }}"
                        class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('training-programs.destroy', $program->id) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this program?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                Delete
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
