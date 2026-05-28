@extends('layouts.app')

@section('title','Edit Institute')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Institute</h4>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('institutes.update',$institute->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Institute Name</label>
                <input type="text"
                       name="institute_name"
                       value="{{ $institute->institute_name }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Institute Code</label>
                <input type="text"
                       name="institute_code"
                       value="{{ $institute->institute_code }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Location</label>
                <input type="text"
                       name="location"
                       value="{{ $institute->location }}"
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

        </form>

    </div>

</div>

@endsection
