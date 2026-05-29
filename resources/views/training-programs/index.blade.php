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

        <table id="programTable" class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Program</th>
                    <th>Duration</th>
                    <th>Reserve %</th>
                    <th>Frequency</th>
                    <th width="150">Action</th>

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

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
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


@push('styles')

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

@endpush


@push('scripts')

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function () {

    $('#programTable').DataTable({

        responsive: true,

        pageLength: 10,

        lengthMenu: [10, 25, 50, 100],

        ordering: true,

        language: {

            search: "Search:",

            lengthMenu: "Show _MENU_ entries",

            info: "Showing _START_ to _END_ of _TOTAL_ programs",

            paginate: {

                previous: "Prev",

                next: "Next"

            }

        }

    });

});

</script>

@endpush