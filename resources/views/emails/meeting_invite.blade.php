<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Meeting Invitation</title>
</head>

<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px;background:#f4f6f9;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 3px 10px rgba(0,0,0,0.05);">

<tr>
<td style="background:#0d6efd;color:#ffffff;text-align:center;padding:20px;font-size:22px;font-weight:bold;">
Meeting Invitation
</td>
</tr>

<tr>
<td style="padding:30px;color:#333;font-size:15px;line-height:1.6;">

<p>Hello <strong>{{ $name }}</strong>,</p>

<p>You are invited to attend the following meeting:</p>

<table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;margin-top:15px;">

<tr style="background:#f8f9fa;">
<td style="border:1px solid #e5e5e5;font-weight:bold;">Meeting Name</td>
<td style="border:1px solid #e5e5e5;">{{ $meeting_name }}</td>
</tr>

<tr>
<td style="border:1px solid #e5e5e5;font-weight:bold;">Meeting Number</td>
<td style="border:1px solid #e5e5e5;">{{ $meeting_number }}</td>
</tr>

<tr style="background:#f8f9fa;">
<td style="border:1px solid #e5e5e5;font-weight:bold;">Date</td>
<td style="border:1px solid #e5e5e5;">{{ $meeting_date }}</td>
</tr>

<tr>
<td style="border:1px solid #e5e5e5;font-weight:bold;">Time</td>
<td style="border:1px solid #e5e5e5;">{{ $meeting_time }}</td>
</tr>

<tr style="background:#f8f9fa;">
<td style="border:1px solid #e5e5e5;font-weight:bold;">Meeting Link</td>
<td style="border:1px solid #e5e5e5;">
<a href="{{ $meeting_link }}" style="color:#0d6efd;text-decoration:none;font-weight:bold;">
Join Meeting
</a>
</td>
</tr>

<tr>
<td style="border:1px solid #e5e5e5;font-weight:bold;">Description</td>
<td style="border:1px solid #e5e5e5;">{{ $description }}</td>
</tr>

</table>

<p style="margin-top:20px;">
Please attend the meeting on time.
</p>

</td>
</tr>

<tr>
<td style="background:#f1f1f1;text-align:center;padding:15px;font-size:12px;color:#777;">
This is an automated meeting invitation.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>