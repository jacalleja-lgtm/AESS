<!DOCTYPE html>
<html>
<head>
    <title>Applicant Rankings Report</title>
    <style>
        /* A4 Landscape setup */
        @page { size: A4 landscape; margin: 20px; }

        body {
            font-family: sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }

        h2, h3 { text-align: center; margin: 5px 0; }
        .filters {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 15px;
        }
        .filters span {
            display: inline-block;
            margin-right: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: auto;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .summary {
            margin-top: 20px;
            text-align: center;
        }

        .summary p {
            margin: 2px 0;
        }

        /* Chart Styles */
        .chart {
            text-align: center;
            margin-top: 20px;
        }
        .bar-container {
            width: 90%;
            background: #f2f2f2;
            margin: 5px auto;
            height: 15px;
            border-radius: 3px;
        }
        .bar {
            height: 15px;
            border-radius: 3px;
        }
        .bar-label {
            font-size: 10px;
            margin-bottom: 2px;
        }
    </style>
</head>
<body>

<h2>Applicant Rankings Report</h2>

<!-- Filters Applied -->
<div class="filters">
    <strong>Filters Applied:</strong>
    @if(request()->filled('position'))
        <span>Position: {{ request('position') }}</span>
    @endif
    @if(request()->filled('department'))
        <span>Department: {{ request('department') }}</span>
    @endif
    @if(request()->filled('period_start') && request()->filled('period_end'))
        <span>Period: {{ request('period_start') }} to {{ request('period_end') }}</span>
    @endif
    @if(!request()->filled('position') && !request()->filled('department') && !request()->filled('period_start'))
        <span>None</span>
    @endif
</div>

<!-- Applicant Table -->
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Position</th>
            <th>Department</th>
            <th>Total Score</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($applicants as $index => $a)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $a->full_name }}</td>
                <td>{{ $a->email }}</td>
                <td>{{ $a->position_applied }}</td>
                <td>{{ $a->department }}</td>
                <td>{{ $a->total_score }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Summary Section -->
<div class="summary">
    <h3>Summary</h3>
    <p>Total Applicants: {{ $applicants->count() }}</p>
    <p>Highest Score: {{ $applicants->max('total_score') }}</p>
    <p>Lowest Score: {{ $applicants->min('total_score') }}</p>
    <p>Average Score: {{ number_format($applicants->avg('total_score'), 2) }}</p>
</div>

<!-- Chart Section -->
<div class="chart">
    <h3>Scores Chart</h3>
    @foreach($applicants as $a)
        <div class="bar-label">{{ $a->full_name }} ({{ $a->total_score }})</div>
        <div class="bar-container">
            <div class="bar" style="width: {{ $a->barWidth }}%; background-color: {{ $a->barColor }};"></div>
        </div>
    @endforeach
</div>

</body>
</html>
