<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Meeting Report</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    font-size:13px;
    margin:40px;
    color:#333;
}

/* HEADER */

.header{
    border-bottom:3px solid #2c3e50;
    padding-bottom:10px;
    margin-bottom:25px;
}

.header h1{
    margin:0;
    font-size:24px;
}

.header .date{
    float:right;
    font-size:12px;
}

/* MEETING CARD */

.meeting-card{
    border:1px solid #ddd;
    padding:20px;
    border-radius:6px;
    margin-bottom:30px;
}

/* MEETING TITLE */

.meeting-title{
    font-size:18px;
    font-weight:bold;
    margin-bottom:10px;
    color:#2c3e50;
}

/* META DATA */

.meta{
    margin-bottom:8px;
}

.meta span{
    font-weight:bold;
    width:140px;
    display:inline-block;
}

/* ATTENDEES */

.attendees{
    margin-top:10px;
}

.attendee-tag{
    display:inline-block;
    border:1px solid #ccc;
    padding:5px 8px;
    margin:3px;
    border-radius:4px;
    background:#f7f7f7;
    font-size:12px;
}

/* MOM SECTION */

.mom-section{
    margin-top:25px;
}

.mom-title{
    font-size:16px;
    font-weight:bold;
    margin-bottom:10px;
    color:#2c3e50;
}

/* MOM TABLE */

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    border:1px solid #ddd;
    padding:8px;
}

th{
    background:#f3f3f3;
}

/* FOOTER */

.footer{
    position:fixed;
    bottom:0;
    left:0;
    right:0;
    text-align:center;
    border-top:1px solid #ccc;
    font-size:11px;
    padding-top:5px;
}

/* PAGE BREAK */

.page-break{
    page-break-after:always;
}

</style>

</head>

<body>

<div class="header">
    <div class="company-name" style="text-align:center">
            <img src="{{ asset('public/theme/dist/img/new-logo.png') }}"  
            alt="OSMC Logo" 
            class="brand-image me-2" 
            style="width:30%;">
        </div>
    

<div class="date">
Generated: {{ date('d-m-Y H:i') }}
</div>

<div style="clear:both;"></div>

</div>


@foreach($meetings as $meeting)

<div class="meeting-card">

<div class="meeting-title">
{{ $meeting->meeting_name }}
</div>

<div class="meta">
<span>Meeting No :</span> {{ $meeting->meeting_number }}
</div>

<div class="meta">
<span>Date :</span> {{ \Carbon\Carbon::parse($meeting->meeting_date)->format('d-m-Y') }}
</div>

<div class="meta">
<span>Time :</span> {{ $meeting->meeting_time }}
</div>


<!-- ATTENDEES -->

<div class="attendees">

<div class="meta">
<span>Attendees :</span>
</div>

@foreach($meeting->users as $user)

<span class="attendee-tag">
{{ $user->name }} ({{ $user->user_code }})
</span>

@endforeach

</div>


<!-- MOM SECTION -->

<div class="mom-section">

<div class="mom-title">
Minutes Of Meeting (MOM)
</div>

<table>

<thead>

<tr>
<th width="5%">#</th>
<th>Status</th>
<th>File</th>
<th>Date</th>
</tr>

</thead>

<tbody>

@forelse($meeting->momRecords as $index=>$mom)

<tr>

<td>{{ $index+1 }}</td>

<td>{{ $mom->status }}</td>

<td>

@if($mom->generated_pdf)

<a href="{{ url('/public/'.$mom->generated_pdf) }}" target="_blank">
View File
</a>

@endif

</td>

<td>
{{ \Carbon\Carbon::parse($mom->created_at)->format('d-m-Y') }}
</td>

</tr>

@empty

<tr>
<td colspan="4" align="center">
No MOM Records
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>

<div class="page-break"></div>

@endforeach


<div class="footer">
Meeting Management System - Confidential Report
</div>


<script>

window.onload = function(){
    window.print();
}

</script>

</body>
</html>