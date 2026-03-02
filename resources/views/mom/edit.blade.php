@extends('layouts.app')
@section('content')

<div class="container">

<h4>Edit MOM</h4>

<form method="POST"
action="{{ route('mom.update',$mom->id) }}"
enctype="multipart/form-data">
@csrf

<label>Upload File</label>
<input type="file" name="uploaded_file" class="form-control">

<br>

<label>Voice Text</label>
<textarea name="voice_text"
class="form-control"
rows="6">{{ $mom->voice_text }}</textarea>

<br>

<button class="btn btn-success">Update</button>
<a href="{{ route('mom.index') }}"
class="btn btn-secondary">Cancel</a>

</form>

</div>

@endsection