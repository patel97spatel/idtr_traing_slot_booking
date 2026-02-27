<!DOCTYPE html>
<html>
<head>
    <title>Meeting Report</title>

    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
        }

        .report-title {
            font-size: 14px;
            margin-top: 5px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #999;
            padding-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background-color: #f2f2f2;
            text-align: left;
            padding: 8px;
            border: 1px solid #000;
        }

        table td {
            padding: 8px;
            border: 1px solid #000;
        }

        .no-border td {
            border: none;
            padding: 4px 0;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            border-top: 1px solid #999;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <!-- HEADER -->
    <div class="header">
        <div class="company-name">OSMC</div>
        <div class="report-title">Official Meeting Report</div>
    </div>

    <!-- MEETING DETAILS -->
    <div class="section-title">Meeting Information</div>

    <table>
        <tr>
            <th width="30%">Meeting Number</th>
            <td>{{ $meeting->meeting_number }}</td>
        </tr>
        <tr>
            <th>Meeting Name</th>
            <td>{{ $meeting->meeting_name }}</td>
        </tr>
        <tr>
            <th>Meeting Date</th>
            <td>{{ \Carbon\Carbon::parse($meeting->meeting_date)->format('d M Y') }}</td>
        </tr>
        <tr>
            <th>Meeting Time</th>
            <td>{{ $meeting->meeting_time }}</td>
        </tr>
    </table>

    <!-- ATTENDEES -->
    <div class="section-title">Attendees</div>

    <table class="no-border">
        <tr>
            <td>
                @php
                    $names = $meeting->users->pluck('user_name')->toArray();
                @endphp

                {{ implode(', ', $names) }}
            </td>
        </tr>
    </table>

    <!-- MEMORANDUM -->
     <!-- Fix the memorandums section -->
    <div class="section-title">Memorandums</div>

    @if($meeting->memorandums->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th width="10%">#</th>
                    <th width="25%">Memorandum No</th>
                    <th>Subject</th>
                    <th width="25%">File</th>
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
                                <a href="{{ asset('public/'.$memo->file_path) }}">View File</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No Memorandums Available</p>
    @endif
    
    <!-- FOOTER -->
    <div class="footer">
        Generated on {{ \Carbon\Carbon::now()->format('d M Y H:i:s') }} | Confidential Document
    </div>

</body>
</html>
