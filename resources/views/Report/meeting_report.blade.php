@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card shadow mb-4">

<div class="card-header bg-primary text-white px-4 py-3 d-flex justify-content-between align-items-center">
<h5 class="mb-0 fw-semibold">Meeting & MOM Report</h5>
</div>

<div class="card-body">

<!-- FILTER SECTION -->

<div class="card border-0 shadow-sm mb-4">
<div class="card-body">

<div class="row g-3 align-items-end">

<div class="col-md-3">
<label class="form-label fw-semibold">Filter Type</label>
<select id="filter_type" class="form-select">
<option value="">Select</option>
<option value="yearly">Yearly</option>
<option value="monthly">Monthly</option>
<option value="weekly">Weekly</option>
<option value="date_range">Date Range</option>
</select>
</div>

<div class="col-md-3 filter-year d-none">
<label class="form-label fw-semibold">Year</label>
<select id="year" class="form-select">

<option value="">Select Year</option>

@for($y = date('Y'); $y >= 2020; $y--)
<option value="{{ $y }}">{{ $y }}</option>
@endfor

</select>
</div>

<div class="col-md-3 filter-month d-none">
<label class="form-label fw-semibold">Month</label>
<select id="month" class="form-select">

<option value="">Select Month</option>

<option value="1">Jan</option>
<option value="2">Feb</option>
<option value="3">Mar</option>
<option value="4">Apr</option>
<option value="5">May</option>
<option value="6">Jun</option>
<option value="7">Jul</option>
<option value="8">Aug</option>
<option value="9">Sep</option>
<option value="10">Oct</option>
<option value="11">Nov</option>
<option value="12">Dec</option>

</select>
</div>

<div class="col-md-3 filter-start d-none">
<label class="form-label fw-semibold">Start Date</label>
<input type="date" id="start_date" class="form-control">
</div>

<div class="col-md-3 filter-end d-none">
<label class="form-label fw-semibold">End Date</label>
<input type="date" id="end_date" class="form-control">
</div>

<div class="col-md-1">
<button class="btn btn-success" id="filterBtn">
Filter
</button>
</div>

<div class="col-md-2">
<button class="btn btn-primary" id="exportPDF">
Export PDF
</button>
</div>

</div>

</div>
</div>


<!-- REPORT TABLE -->

<div class="table-responsive">

<table id="reportTable"
class="table table-bordered table-hover table-striped"
style="width:100%">

<thead class="table-dark">

<tr>
<th>#</th>
<th>Meeting No</th>
<th>Meeting Name</th>
<th>Date</th>
<th>Time</th>
<th>Attendees</th>
<th>MOM</th>
</tr>

</thead>

</table>

</div>

</div>
</div>
</div>



<!-- MOM MODAL -->

<div class="modal fade" id="momModal">

<div class="modal-dialog modal-lg">

<div class="modal-content">

<div class="modal-header bg-primary text-white">

<h5 class="modal-title">MOM Details</h5>

<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<table class="table table-striped table-bordered">

<thead class="table-dark">

<tr>
<th>SL</th>
<th>Date</th>
<th>File</th>
<th>Status</th>
</tr>

</thead>

<tbody id="momBody"></tbody>

</table>

</div>

</div>

</div>

</div>



<!-- ATTENDEE MODAL -->

<div class="modal fade" id="attendeeModal">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header bg-primary text-white">

<h5 class="modal-title">Meeting Attendees</h5>

<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<table class="table table-striped table-bordered">

<thead class="table-dark">

<tr>
<th>SL</th>
<th>Name</th>
<th>User Code</th>
</tr>

</thead>

<tbody id="attendeeBody"></tbody>

</table>

</div>

</div>

</div>

</div>

@endsection



@push('styles')

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

@endpush



@push('scripts')

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function () {

var table = $('#reportTable').DataTable({

processing:true,
serverSide:true,

ajax:{
url:"{{ route('meeting.report.data') }}",
data:function(d){

d.filter_type = $('#filter_type').val();
d.year = $('#year').val();
d.month = $('#month').val();
d.start_date = $('#start_date').val();
d.end_date = $('#end_date').val();

}
},

columns:[

{data:'DT_RowIndex',orderable:false,searchable:false},

{data:'meeting_number'},

{data:'meeting_name'},

{data:'meeting_date'},

{data:'meeting_time'},

{
data:'attendees',
render:function(data,type,row){

return `<span class="badge bg-info viewAttendees"
style="cursor:pointer"
data-id="${row.id}">
👥 ${row.attendees_count} Attendees
</span>`;

}
},

{
data:'mom_count',
render:function(data,type,row){

return `<span class="badge bg-success viewMom"
style="cursor:pointer"
data-id="${row.id}">
📄 ${row.mom_total} MOM
</span>`;

}
}

],

order:[[1,'ASC']]

});



/* FILTER */

$('#filter_type').change(function(){

let type=$(this).val();

$('.filter-year,.filter-month,.filter-start,.filter-end').addClass('d-none');

if(type=='yearly'){
$('.filter-year').removeClass('d-none');
}

if(type=='monthly'){
$('.filter-year,.filter-month').removeClass('d-none');
}

if(type=='date_range'){
$('.filter-start,.filter-end').removeClass('d-none');
}

});

$('#filterBtn').click(function(){
table.ajax.reload();
});



/* MOM VIEW */

$(document).on('click','.viewMom',function(){

let id=$(this).data('id');

$.get("{{ url('meeting/mom-details') }}/"+id,function(data){

let html='';

data.forEach(function(row,index){

html+=`

<tr>
<td>${index+1}</td>
<td>${row.created_at_formatted}</td>
<td>
${row.generated_pdf
? `<a href="{{ url('public') }}/${row.generated_pdf}" target="_blank">View</a>`
: 'No File'}
</td>
<td>${row.status ?? ''}</td>
</tr>

`;

});

$('#momBody').html(html);

$('#momModal').modal('show');

});

});



/* ATTENDEES VIEW */

$(document).on('click','.viewAttendees',function(){

let id=$(this).data('id');

$.get("meeting/attendees/"+id,function(data){

let html='';

data.forEach(function(user,index){

html+=`

<tr>

<td>${index+1}</td>

<td>${user.name}</td>

<td>${user.user_code}</td>

</tr>

`;

});

$('#attendeeBody').html(html);

$('#attendeeModal').modal('show');

});

});



/* EXPORT PDF */

$('#exportPDF').click(function(){

let filter_type=$('#filter_type').val();
let year=$('#year').val();
let month=$('#month').val();
let start_date=$('#start_date').val();
let end_date=$('#end_date').val();

let url="{{ url('meeting/report/pdf') }}?filter_type="+filter_type+
"&year="+year+
"&month="+month+
"&start_date="+start_date+
"&end_date="+end_date;

window.open(url,'_blank');

});

});

</script>

@endpush