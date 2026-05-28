@extends('layouts.app')

@section('title','Edit Program')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Training Program</h4>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('training-programs.update',$program->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Program Name</label>
                <input type="text"
                       name="program_name"
                       value="{{ $program->program_name }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Duration Days</label>
                <input type="number"
                       name="duration_days"
                       value="{{ $program->duration_days }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Reserve Quota %</label>
                <input type="number"
                       name="reserve_quota_percent"
                       value="{{ $program->reserve_quota_percent }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Frequency Days</label>
                <input type="number"
                       name="frequency_days"
                       value="{{ $program->frequency_days }}"
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

        </form>

    </div>

</div>

@endsection
