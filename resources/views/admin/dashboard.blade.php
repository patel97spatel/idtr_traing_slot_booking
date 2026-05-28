@extends('layouts.app')

@section('title','Admin Dashboard')

@section('content')

<div class="row">

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h4>{{ $totalInstitutes }}</h4>
                <p>Total Institutes</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h4>{{ $totalPrograms }}</h4>
                <p>Training Programs</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h4>{{ $totalBatches }}</h4>
                <p>Total Batches</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h4>{{ $totalBookings }}</h4>
                <p>Total Bookings</p>
            </div>
        </div>
    </div>

</div>

@endsection
