<h3>Minutes of Meeting</h3>

<p><strong>Meeting:</strong> {{ $mom->meeting->meeting_name }}</p>
<p><strong>Meeting No:</strong> {{ $mom->meeting->meeting_number }}</p>
<p><strong>Date:</strong> {{ $mom->meeting->meeting_date }}</p>

<hr>

<p>{!! nl2br($mom->voice_text) !!}</p>