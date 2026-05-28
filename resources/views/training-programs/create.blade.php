@extends('layouts.app')

@section('title','Create Program')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Create Training Program</h4>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('training-programs.store') }}">
            @csrf

            <div class="mb-3">
                <label>Program Name</label>
                <input type="text" name="program_name" class="form-control">
            </div>

            <div class="mb-3">
                <label>Duration Days</label>
                <input type="number" name="duration_days" class="form-control">
            </div>

            <div class="mb-3">
                <label>Reserve Quota %</label>
                <input type="number" name="reserve_quota_percent" class="form-control">
            </div>

            <div class="mb-3">
                <label>Frequency Days</label>
                <input type="number" name="frequency_days" class="form-control">
            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-success">
                    Save
                </button>

                <a href="{{ route('training-programs.index') }}"
                class="btn btn-danger">
                    Back
                </a>

            </div>



        </form>

    </div>

</div>

@endsection
