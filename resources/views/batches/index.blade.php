@extends('layouts.app')

@section('title','Batches')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">Batches</h4>

        <a href="{{ route('batches.create') }}"
           class="btn btn-success ms-auto">
            Add Batch
        </a>

    </div>

    <div class="card-body">

        <table id="batchTable" class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Batch</th>
                    <th>Institute</th>
                    <th>Program</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th width="150">Actions</th>

                </tr>

            </thead>

            <tbody>

                @foreach($batches as $batch)

                <tr>

                    <td>{{ $batch->id }}</td>

                    <td>{{ $batch->batch_name }}</td>

                    <td>{{ $batch->institute->institute_name ?? '' }}</td>

                    <td>{{ $batch->trainingProgram->program_name ?? '' }}</td>

                    <td>
                        {{ date('d-m-Y', strtotime($batch->batch_start_date)) }}
                    </td>

                    <td>
                        {{ date('d-m-Y', strtotime($batch->batch_end_date)) }}
                    </td>

                    <td>{{ $batch->total_capacity }}</td>

                    <td>

                        @if($batch->status == 'open')

                            <span class="badge bg-success">
                                Open
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Closed
                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('batches.edit',$batch->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('batches.destroy',$batch->id) }}"
                              method="POST"
                              style="display:inline-block;"
                              onsubmit="return confirm('Are you sure want to delete this batch?')">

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

    $('#batchTable').DataTable({

        responsive: true,

        pageLength: 10,

        lengthMenu: [10, 25, 50, 100],

        ordering: true,

        language: {

            search: "Search:",

            lengthMenu: "Show _MENU_ entries",

            info: "Showing _START_ to _END_ of _TOTAL_ batches",

            paginate: {

                previous: "Prev",

                next: "Next"

            }

        }

    });

});

</script>

@endpush