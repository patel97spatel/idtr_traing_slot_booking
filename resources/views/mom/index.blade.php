@extends('layouts.app')
@section('content')

<div class="container">

<h4 class="mb-4">Minutes of Meeting (MOM)</h4>

<!-- ================= TOAST ================= -->

<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
    <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">
                Success
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", function(){
    showToast("{{ session('success') }}","success");
});
</script>
@endif


<!-- ================= SELECT MEETING ================= -->

<form method="GET" class="mb-4">
<select name="meeting_id" onchange="this.form.submit()" class="form-control">
<option value="">Select Meeting</option>
@foreach($meetings as $m)
<option value="{{ $m->id }}"
{{ request('meeting_id')==$m->id?'selected':'' }}>
{{ $m->meeting_name }} ({{ $m->meeting_number }})
</option>
@endforeach
</select>
</form>


@if($meeting)

<div class="card mb-4 shadow-sm">
<div class="card-body">

<form method="POST" action="{{ route('mom.store') }}" enctype="multipart/form-data">
@csrf

<input type="hidden" name="meeting_id" value="{{ $meeting->id }}">

<div class="mb-3">
<label><strong>Upload MOM File</strong></label>
<input type="file" name="uploaded_file" class="form-control">
</div>

<div class="mb-3">
<label><strong>Voice to Text</strong></label>

<textarea name="voice_text" id="voice_text"
class="form-control" rows="6"></textarea>

<div class="mt-2">
<button type="button" onclick="startVoice()" class="btn btn-success btn-sm">
🎤 Start
</button>

<button type="button" onclick="stopVoice()" class="btn btn-danger btn-sm">
⏹ Stop
</button>
</div>

</div>

<div class="text-end mt-3">

<a href="{{ route('mom.index') }}"
class="btn btn-secondary me-2">
Cancel
</a>

<button type="submit"
class="btn btn-primary">
Save
</button>

</div>

</form>

</div>
</div>

@endif


<!-- ================= LIST VIEW ================= -->

<h5>MOM Records</h5>

<table class="table table-bordered table-striped">
<tr>
<th>ID</th>
<th>Meeting</th>
<th>Status</th>
<th>Action</th>
</tr>

@foreach($momRecords as $mom)
<tr>
<td>{{ $mom->id }}</td>
<td>{{ $mom->meeting->meeting_name ?? '' }}</td>
<td>{{ $mom->status }}</td>
<td>

@if($mom->generated_pdf)
<a href="{{ asset($mom->generated_pdf) }}"
   target="_blank"
   class="btn btn-outline-danger btn-sm">
   📄
</a>
@endif

<button onclick="openModal({{ $mom->id }}, {{ $mom->meeting_id }})"
class="btn btn-outline-primary btn-sm">
Generate & Send
</button>

</td>
</tr>
@endforeach

</table>

</div>


<!-- ================= MODAL ================= -->

<div class="modal fade" id="actionModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header bg-primary text-white">
<h5 class="modal-title">Generate & Send MOM</h5>
<button type="button" class="btn-close"
data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="hidden" id="modal_mom_id">

<label><strong>Select Attendees</strong></label>

<select id="modal_attendees"
multiple
class="form-control"
style="height:150px;">
@foreach($attendees as $user)
<option value="{{ $user->id }}">
{{ $user->name }}
</option>
@endforeach
</select>

</div>

<div class="modal-footer">
<button type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">
Cancel
</button>

<button onclick="generateSend()"
class="btn btn-success">
Generate & Send
</button>
</div>

</div>
</div>
</div>


<script>

/* ================= TOASTER ================= */

function showToast(message,type){

let toastEl=document.getElementById('liveToast');
let toastMsg=document.getElementById('toastMessage');

toastMsg.innerText=message;

toastEl.classList.remove('bg-success','bg-danger');

if(type=="error"){
toastEl.classList.add('bg-danger');
}else{
toastEl.classList.add('bg-success');
}
let toast=new bootstrap.Toast(toastEl);
toast.show();
}

$(document).ready(function() {
    $('#modal_attendees').select2({
        dropdownParent: $('#actionModal'),
        width: '100%'
    });
});


/* ================= VOICE ================= */

let recognition;

function startVoice(){

if(!('webkitSpeechRecognition' in window)){
showToast("Voice not supported in this browser","error");
return;
}

recognition=new webkitSpeechRecognition();
recognition.continuous=true;
recognition.interimResults=true;
recognition.lang="en-IN";

recognition.onresult=function(event){
let transcript="";
for(let i=event.resultIndex;i<event.results.length;i++){
if(event.results[i].isFinal){
transcript+=event.results[i][0].transcript+" ";
}
}
document.getElementById('voice_text').value+=transcript;
};

recognition.start();
showToast("Voice recording started","success");
}

function stopVoice(){
if(recognition){
recognition.stop();
showToast("Voice recording stopped","success");
}
}


/* ================= MODAL ================= */

function openModal(momId, meetingId){

    document.getElementById('modal_mom_id').value = momId;

    fetch("{{ url('mom/attendees') }}/" + meetingId)
    .then(res => {
        if (!res.ok) {
            throw new Error("Network response was not ok");
        }
        return res.json();
    })
    .then(data => {

    let select = $('#modal_attendees');
    select.empty();

    data.forEach(user => {
        select.append(new Option(user.name, user.id));
    });

    // Destroy old select2
    select.select2('destroy');

    // Reinitialize
    select.select2({
        dropdownParent: $('#actionModal'),
        width: '100%'
    });
})
    .catch(error => {
        console.log(error);
        showToast("Unable to load attendees","error");
    });

    let modal = new bootstrap.Modal(document.getElementById('actionModal'));
    modal.show();
}


/* ================= SEARCH ATTENDEE ================= */

// document.getElementById('searchAttendee').addEventListener('keyup',function(){
// let filter=this.value.toLowerCase();
// let options=document.getElementById('modal_attendees').options;

// for(let i=0;i<options.length;i++){
// let txt=options[i].text.toLowerCase();
// options[i].style.display=txt.includes(filter)?'':'none';
// }
// });


/* ================= GENERATE & SEND ================= */

function generateSend(){

let momId=document.getElementById('modal_mom_id').value;

let attendees=Array.from(
document.getElementById('modal_attendees').selectedOptions
).map(option=>option.value);

fetch("{{ route('mom.generate.send') }}",{
method:"POST",
headers:{
"X-CSRF-TOKEN":"{{ csrf_token() }}",
"Content-Type":"application/json"
},
body:JSON.stringify({
mom_id:momId,
attendees:attendees
})
})
.then(res=>res.json())
.then(data=>{
if(data.success){
showToast("PDF Generated & Sent Successfully","success");
location.reload();
}else{
showToast("Something went wrong","error");
}
})
.catch(()=>{
showToast("Server Error","error");
});

}

</script>

@endsection