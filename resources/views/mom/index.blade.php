@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Page Title --}}
    <div class="text mb-4">
        <h3 class="fw-bold">Meeting MOM</h3>
    </div>

    {{-- Meeting Select --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('mom.index') }}">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <label class="fw-bold">Select Meeting</label>
                    </div>
                    <div class="col-md-6">
                        <select name="meeting_id" class="form-control" onchange="this.form.submit()">
                            <option value="">--- Select Meeting ---</option>
                            @foreach($meeting_list as $meetingOption)
                                <option value="{{ $meetingOption->id }}"
                                    {{ (isset($meeting_id) && $meetingOption->id == $meeting_id) ? 'selected' : '' }}>
                                    {{ $meetingOption->meeting_name }} ({{ $meetingOption->meeting_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Show MOM Section Only if Meeting Selected --}}
    @if(isset($meeting_id) && $meeting_id > 0)

        {{-- Center Meeting Title --}}
        <div class="text-center mb-3">
            <h4 class="text-primary">
                {{ $meeting->meeting_name }} 
            </h4>
            <p class="text-muted">
                Minutes of Meeting details and updates
            </p>
        </div>

        @php
            $attendees = [];
            if(isset($meeting->attendees)) {
                $attendees = is_array($meeting->attendees)
                             ? $meeting->attendees
                             : explode(',', $meeting->attendees);
            }
        @endphp

        {{-- Card for MOM Content --}}
        <div class="card shadow">
            <div class="card-body">

                @if($mom_meta->isEmpty())

                    {{-- New MOM Upload --}}
                    <form action="{{ route('mom.save') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="meet_id" value="{{ $meeting_id }}">

                        <div class="mb-3">
                            <label class="fw-bold">Upload MOM File</label>
                            <input type="file" class="form-control" name="mom_up_file" required>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Attendees</label><br>
                            @foreach($attendees as $att)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" 
                                           name="mom_user[]" value="{{ $att }}" checked>
                                    <label class="form-check-label">{{ $att }}</label>
                                </div>
                            @endforeach
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success px-4">Save MOM</button>
                        </div>
                    </form>

                @else

                    {{-- Update Existing MOM --}}
                    <form action="{{ route('mom.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="meet_id" value="{{ $meeting_id }}">

                        <div class="mb-3">
                            <label class="fw-bold">Update MOM File</label>
                            <input type="file" class="form-control" name="mom_update_file">
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Attendees</label><br>
                            @foreach($attendees as $att)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox"
                                           name="mom_update_user[]" value="{{ $att }}"
                                           {{ in_array($att, $mom_meta->pluck('attendee')->toArray()) ? 'checked' : '' }}>
                                    <label class="form-check-label">{{ $att }}</label>
                                </div>
                            @endforeach
                        </div>
                        <hr>

                        <h5 class="mb-3 text-secondary">MOM Extract / Description</h5>

                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Particular</th>
                                    <th>File</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mom_meta as $index => $mom)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $mom->meta_key }}</td>
                                    <td>
                                        @if($mom->meta_value)
                                            <a href="{{ asset('uploads/mom/'.$mom->meta_value) }}" target="_blank">
                                                View File
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <textarea class="form-control"
                                            name="extract_content[{{ $mom->id }}]"
                                            rows="2">{{ $mom->comment }}</textarea>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary px-4">Update MOM</button>
                        </div>

                    </form>

                @endif

            </div>
        </div>

    @endif

</div>
@endsection