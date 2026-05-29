@extends('layouts.app')

@section('title','Edit Batch')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between">

        <h4>Edit Batch</h4>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('batches.update',$batch->id) }}">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Institute</label>

                    <select name="institute_id"
                            class="form-control">

                        @foreach($institutes as $institute)

                            <option value="{{ $institute->id }}"
                                {{ $batch->institute_id == $institute->id ? 'selected' : '' }}>

                                {{ $institute->institute_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Program</label>

                    <select name="training_program_id"
                            class="form-control">

                        @foreach($programs as $program)

                            <option value="{{ $program->id }}"
                                {{ $batch->training_program_id == $program->id ? 'selected' : '' }}>

                                {{ $program->program_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                 <div class="col-md-6 mb-3">

                    <label>Batch Start Date</label>

                    <input type="text"
                        class="form-control"
                        value="{{ date('d-m-Y', strtotime($batch->batch_start_date)) }}"
                        readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Batch End Date</label>

                    <input type="text"
                        class="form-control"
                        value="{{ date('d-m-Y', strtotime($batch->batch_end_date)) }}"
                        readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Batch Name</label>

                    <input type="text"
                           name="batch_name"
                           class="form-control"
                           value="{{ $batch->batch_name }}">

                </div>

                <div class="col-md-6 mb-3">

                    <label>Total Capacity</label>

                    <input type="number"
                           name="total_capacity"
                           class="form-control"
                           value="{{ $batch->total_capacity }}">

                </div>

            </div>

            <button type="submit"
                    class="btn btn-success">
                Update
            </button>
            <a href="{{ route('batches.index') }}"
            class="btn btn-danger">
                Back
            </a>

        </form>

    </div>

</div>

@endsection