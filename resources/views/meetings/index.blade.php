@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white px-4 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Meetings</h5>

                {{-- Show Create Button Only For Super Admin --}}
                @if(Auth::user()->role === 'super_admin')
                <button type="button" 
                        class="btn btn-light btn-sm shadow-sm" 
                        data-bs-toggle="modal" 
                        data-bs-target="#meetingModal" 
                        data-action="create"
                        data-url="{{ route('meetings.create') }}">
                    <i class="bi bi-plus-lg me-1"></i> Schedule Meeting
                </button>
                @endif
            </div>
        </div>

        <div class="card-body">
            <table id="meetingsTable" 
                   class="table table-bordered table-hover table-striped" 
                   style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Meeting No</th>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Attendees</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="meetingModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="meetingModalLabel">Loading...</h5>
                <button type="button" 
                        class="btn-close btn-close-white" 
                        data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body p-0"></div>
        </div>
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

    var table = $('#meetingsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('meetings.index') }}",
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'meeting_number' },
            { data: 'meeting_name' },
            { data: 'meeting_date' },
            { data: 'meeting_time' },
            { data: 'attendees' },
            { data: 'actions', orderable: false, searchable: false }
        ],
        order: [[3, 'desc']]
    });

    // Load Modal (Create / Edit / View)
    $('#meetingModal').on('show.bs.modal', function (e) {

        var button = $(e.relatedTarget);
        var action = button.data('action');
        var url = button.data('url');

        var title = action === 'create' ? 'Create New Meeting' :
                   (action === 'edit' ? 'Edit Meeting' : 'Meeting Details');

        $('#meetingModalLabel').text(title);

        $('.modal-body').html(
            '<div class="text-center p-5">' +
            '<div class="spinner-border text-primary"></div>' +
            '<p class="mt-3">Loading...</p>' +
            '</div>'
        );

        $.get(url, function (data) {
            $('.modal-body').html(data);
        }).fail(function () {
            $('.modal-body').html(
                '<div class="alert alert-danger p-4">' +
                'Error loading. Please try again.' +
                '</div>'
            );
        });
    });

    // Refresh Table After Modal Close
    $('#meetingModal').on('hidden.bs.modal', function () {
        table.ajax.reload();
    });

    // Delete Button
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    // Inactive Button
    $(document).on('click', '.inactive-btn', function () {

        var url = $(this).data('url');

        Swal.fire({
            title: 'Are you sure?',
            text: "This meeting will be marked as inactive!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#000',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Inactivate'
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {

                        Swal.fire(
                            'Updated!',
                            response.message,
                            'success'
                        );

                        table.ajax.reload();
                    },
                    error: function () {
                        Swal.fire(
                            'Error!',
                            'Something went wrong.',
                            'error'
                        );
                    }
                });
            }
        });
    });

});
</script>
@endpush