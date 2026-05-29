@extends('layouts.app')

@section('title','Create Batch')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">Create Batch</h4>

    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('batches.store') }}">

            @csrf

            <div class="row">

                {{-- Institute --}}
                <div class="col-md-6 mb-3">

                    <label>Institute</label>

                    <select name="institute_id"
                            id="institute_id"
                            class="form-control"
                            required>

                        <option value="">Select Institute</option>

                        @foreach($institutes as $institute)

                            <option value="{{ $institute->id }}">
                                {{ $institute->institute_name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Program --}}
                <div class="col-md-6 mb-3">

                    <label>Training Program</label>

                    <select name="training_program_id"
                            class="form-control"
                            required>

                        <option value="">Select Program</option>

                        @foreach($programs as $program)

                            <option value="{{ $program->id }}">
                                {{ $program->program_name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Batch Name --}}
                <div class="col-md-6 mb-3">

                    <label>Batch Name</label>

                    <input type="text"
                           name="batch_name"
                           class="form-control"
                           required>

                </div>

                {{-- Start Date --}}
                <div class="col-md-6 mb-3">

                    <label>Batch Start Date</label>

                    <input type="date"
                           name="batch_start_date"
                           id="batch_start_date"
                           class="form-control"
                           required>

                </div>

                {{-- Capacity --}}
                <div class="col-md-6 mb-3">

                    <label>Total Capacity</label>

                    <input type="number"
                           name="total_capacity"
                           class="form-control"
                           required>

                </div>

            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-success">
                    Save
                </button>

                <a href="{{ route('batches.index') }}"
                   class="btn btn-danger">
                    Back
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')

<script>

$(document).ready(function () {

    $('#institute_id').change(function () {

        let instituteId = $(this).val();

        if (instituteId != '') {

            $.ajax({

                url: "{{ url('admin/get-batch-date') }}/" + instituteId,

                type: "GET",

                success: function (response) {

                    console.log(response);

                    if (response.exists) {

                        $('#batch_start_date')
                            .val(response.date)
                            .attr('readonly', true);

                    } else {

                        $('#batch_start_date')
                            .val('')
                            .attr('readonly', false);

                    }

                },

                error: function (xhr) {

                    console.log(xhr.responseText);

                }

            });

        }

    });

});

</script>

@endpush
