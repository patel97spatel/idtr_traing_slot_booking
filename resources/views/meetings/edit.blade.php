<div class="p-4">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('meetings.update', $meeting->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Meeting Name</label>
                <input type="text" name="meeting_name" class="form-control" value="{{ old('meeting_name', $meeting->meeting_name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Meeting Number</label>
                <input type="text" class="form-control" readonly value="{{ $meeting->meeting_number }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Meeting Date</label>
                <input type="date" name="meeting_date" class="form-control" value="{{ old('meeting_date', $meeting->meeting_date) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Meeting Time</label>
                <input type="time" name="meeting_time" class="form-control" value="{{ old('meeting_time', $meeting->meeting_time) }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Meeting Link</label>
                <input type="url" name="meeting_link" class="form-control" value="{{ old('meeting_link', $meeting->meeting_link) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description', $meeting->description) }}</textarea>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Attendees</label>
            <select name="attendees[]" class="form-select select2-checkbox" multiple required>
                @php $selected = old('attendees', $meeting->users->pluck('id')->toArray()); @endphp
                @forelse($users as $user)
                    <option value="{{ $user->id }}" {{ in_array($user->id, $selected) ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @empty
                    <option disabled>No users available</option>
                @endforelse
            </select>
        </div>

        <h6 class="mb-3">Memorandum Details</h6>
        <div id="memorandum-wrapper" class="mb-3">
            @forelse($meeting->memorandums as $index => $memo)
                <div class="row mb-3 memorandum-row">
                    <div class="col-md-3">
                        <input type="text" name="memorandum_no[]" class="form-control" value="{{ old("memorandum_no.$index", $memo->memo_no) }}" placeholder="Memo No">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="memorandum_subject[]" class="form-control" value="{{ old("memorandum_subject.$index", $memo->subject) }}" placeholder="Subject">
                    </div>
                    <div class="col-md-3">
                        <input type="file" name="memorandum_file[]" class="form-control">
                        @if($memo->file_path)
                            <small class="text-success"><a href="{{ asset('public/' . $memo->file_path) }}" target="_blank">View File</a></small>
                        @endif
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger w-100" onclick="this.closest('.memorandum-row').remove()">Remove</button>
                    </div>
                </div>
            @empty
                <p class="text-muted">No memorandums yet.</p>
            @endforelse
        </div>

        <div class="text-end mb-4">
            <button type="button" class="btn btn-success" onclick="addMemorandumRow()">
                <i class="bi bi-plus-lg"></i> Add More
            </button>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Meeting</button>
        </div>
    </form>
</div>

<script>
function addMemorandumRow() {
    let wrapper = document.getElementById('memorandum-wrapper');
    let row = `
        <div class="row mb-3 memorandum-row">
            <div class="col-md-3"><input type="text" name="memorandum_no[]" class="form-control" placeholder="Memo No"></div>
            <div class="col-md-4"><input type="text" name="memorandum_subject[]" class="form-control" placeholder="Subject"></div>
            <div class="col-md-3"><input type="file" name="memorandum_file[]" class="form-control"></div>
            <div class="col-md-2"><button type="button" class="btn btn-danger w-100" onclick="this.closest('.memorandum-row').remove()">Remove</button></div>
        </div>
    `;
    wrapper.insertAdjacentHTML('beforeend', row);
}

$(document).ready(function() {
    $('.select2-checkbox').select2({
        placeholder: "Select Attendees",
        allowClear: true,
        width: '100%'
    });
});
</script>