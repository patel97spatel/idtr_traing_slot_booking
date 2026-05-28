resources/views/admin/institutes/create.blade.php
@extends('layouts.app')

@section('title','Create Institute')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Create Institute</h4>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('institutes.store') }}">
            @csrf

            <div class="mb-3">
                <label>Institute Name</label>
                <input type="text" name="institute_name" class="form-control">
            </div>

            <div class="mb-3">
                <label>Institute Code</label>
                <input type="text" name="institute_code" class="form-control">
            </div>

            <div class="mb-3">
                <label>Location</label>
                <input type="text" name="location" class="form-control">
            </div>

            <div class="mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>
            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-success">
                    Save
                </button>

                <a href="{{ route('institutes.index') }}"
                class="btn btn-danger">
                    Back
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
