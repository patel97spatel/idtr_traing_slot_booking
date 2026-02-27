<div class="p-4">

    <h5 class="text-primary mb-3">{{ $meeting->meeting_name }}</h5>

    <div class="row small">
        <div class="col-md-6 mb-2">
            <strong>Meeting No:</strong><br>
            {{ $meeting->meeting_number }}
        </div>

        <div class="col-md-6 mb-2">
            <strong>Date:</strong><br>
            {{ \Carbon\Carbon::parse($meeting->meeting_date)->format('d M Y') }}
        </div>

        <div class="col-md-6 mb-2">
            <strong>Time:</strong><br>
            {{ $meeting->meeting_time }}
        </div>

        <div class="col-md-6 mb-2">
            <strong>Meeting Link:</strong><br>
            @if($meeting->meeting_link)
                <a href="{{ $meeting->meeting_link }}" target="_blank">Join</a>
            @else
                -
            @endif
        </div>

        <div class="col-12 mt-2">
            <strong>Description:</strong>
            <div class="border rounded p-2 bg-light small">
                {{ $meeting->description ?? 'N/A' }}
            </div>
        </div>
    </div>

    <hr>

    <strong>Attendees:</strong>
    <div class="mt-2 mb-3">
        @forelse($meeting->users as $user)
            <span class="badge bg-info text-dark me-1 mb-1">
                {{ $user->name }}
            </span>
        @empty
            <span class="text-muted small">No attendees</span>
        @endforelse
    </div>

    <hr>

    <h6 class="text-secondary">Memorandums</h6>

    @if($meeting->memorandums->count() > 0)
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No</th>
                        <th>Subject</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meeting->memorandums as $index => $memo)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $memo->memo_no ?? '-' }}</td>
                            <td>{{ $memo->subject ?? '-' }}</td>
                            <td>
                                @if($memo->file_path)
                                    <a href="{{ asset('public/'.$memo->file_path) }}" target="_blank">
                                        View
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted small">No memorandums available</p>
    @endif

</div>