<div class="p-4">

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('meetings.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- BASIC DETAILS -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Meeting Name</label>
                <input type="text" name="meeting_name" class="form-control" value="{{ old('meeting_name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Meeting Number</label>
                <input type="text" class="form-control" readonly value="{{ $nextNumber }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Meeting Date</label>
                <input type="date" name="meeting_date" class="form-control" value="{{ old('meeting_date') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Meeting Time</label>
                <input type="time" name="meeting_time" class="form-control" value="{{ old('meeting_time') }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Meeting Link</label>
                <input type="url" name="meeting_link" class="form-control" value="{{ old('meeting_link') }}" placeholder="https://example.com/meeting-link">
            </div>
            <div class="col-md-6">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Enter meeting description">{{ old('description') }}</textarea>
            </div>
        </div>

        <!-- Attendees -->
         
    <div class="mb-4">
        <label class="form-label">Attendees</label>
        <select name="attendees[]" class="form-select select2-checkbox" multiple required>
            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

        <!-- Memorandum -->
        <h6 class="mb-3">Memorandum Details</h6>
        <div id="memorandum-wrapper">
            <div class="row mb-3 memorandum-row">
                <div class="col-md-3"><input type="text" name="memorandum_no[]" class="form-control" placeholder="Memorandum No"></div>
                <div class="col-md-4"><input type="text" name="memorandum_subject[]" class="form-control" placeholder="Subject"></div>
                <div class="col-md-3"><input type="file" name="memorandum_file[]" class="form-control"></div>
                <div class="col-md-2"><button type="button" class="btn btn-success w-100" onclick="addRow()">+ Add</button></div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Meeting</button>
        </div>
    </form>
</div>

<script>
function addRow() {
    let wrapper = document.getElementById('memorandum-wrapper');
    let row = `
        <div class="row mb-3 memorandum-row">
            <div class="col-md-3"><input type="text" name="memorandum_no[]" class="form-control" placeholder="Memorandum No"></div>
            <div class="col-md-4"><input type="text" name="memorandum_subject[]" class="form-control" placeholder="Subject"></div>
            <div class="col-md-3"><input type="file" name="memorandum_file[]" class="form-control"></div>
            <div class="col-md-2"><button type="button" class="btn btn-danger w-100" onclick="this.closest('.memorandum-row').remove()">Remove</button></div>
        </div>
    `;
    wrapper.insertAdjacentHTML('beforeend', row);
}
</script>

   <script>
$(document).ready(function () {

    function initSelect2() {
        $('.select2-checkbox').select2({
            placeholder: "Search & Select Attendees",
            allowClear: true,
            dropdownParent: $('#meetingModal'),
            width: '100%'
        });
    }

    // Initialize immediately
    initSelect2();

    // Also reinitialize when modal opens
    $('#meetingModal').on('shown.bs.modal', function () {
        initSelect2();
    });

});
</script>
