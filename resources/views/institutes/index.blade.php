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

        <table id="institutesTable" class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th width="150">Action</th>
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
                        @if($institute->status == 1)

                            <span class="badge bg-success">
                                Active
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Inactive
                            </span>

                        @endif
                    </td>

                    <td class="d-flex gap-1">

                        <!-- Edit -->
                        <a href="{{ route('institutes.edit',$institute->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil-square"></i>

                        </a>

                        <!-- Delete -->
                        <form action="{{ route('institutes.destroy',$institute->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure want to delete this institute?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">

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


@push('styles')

<link rel="stylesheet"
      href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

@endpush


@push('scripts')

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function () {

    $('#institutesTable').DataTable({

        responsive: true,
        autoWidth: false,
        pageLength: 10,

    });

});

</script>

@endpush