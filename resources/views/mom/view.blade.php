@extends('layouts.app')
@section('content')

<div class="container">

<h4>MOM Details</h4>

<p><strong>Meeting:</strong> {{ $mom->meeting->meeting_name }}</p>

@if($mom->uploaded_file)
<p>
<strong>Uploaded File:</strong>
<a href="{{ asset($mom->uploaded_file) }}" target="_blank">
View File
</a>
</p>
@endif

<hr>

<p>{!! nl2br($mom->voice_text) !!}</p>

<a href="{{ route('mom.index') }}" class="btn btn-secondary mt-3">
Back
</a>

</div>

@endsection