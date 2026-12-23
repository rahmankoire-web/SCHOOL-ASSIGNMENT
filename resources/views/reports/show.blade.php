<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Academic Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 25px;
            color: #172b4d;
        }

        .report {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 10px;
        }

        .school {
            text-align: center;
            border-bottom: 3px solid #123456;
            padding-bottom: 15px;
        }

        .school h1 {
            color: #123456;
            margin-bottom: 5px;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: 25px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #d5dce5;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #123456;
            color: white;
        }

        .notice {
            background: #f1f5f9;
            padding: 20px;
            margin-top: 25px;
        }

        .actions {
            max-width: 850px;
            margin: 20px auto;
            text-align: right;
        }

        button {
            background: #123456;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        @media print {
            body { background: white; padding: 0; }
            .report { box-shadow: none; }
            .actions { display: none; }
        }
    </style>
</head>

<body>

<div class="actions">
    <button onclick="window.print()">Print / Save PDF</button>
</div>

<div class="report">

    <div class="school">
        <h1>Your School Name</h1>
        <p>STUDENT ACADEMIC PERFORMANCE REPORT</p>
        <p>Academic Year: {{ $year ?: 'All Years' }} | Term: {{ $term ?: 'All Terms' }}</p>
    </div>

    <div class="details">
        <div><strong>Student Name:</strong>
            {{ $student->name ?? 'N/A' }}
        </div>

        <div><strong>Admission Number:</strong>
            {{ $student->admission_number ?? 'N/A' }}
        </div>

        <div><strong>Class:</strong> __________</div>
        <div><strong>Class Teacher:</strong> __________</div>
    </div>

    <h3>Academic Performance</h3>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Marks</th>
                <th>Grade</th>
                <th>Teacher's Comment</th>
            </tr>
        </thead>

        <tbody>
            @forelse($marks as $mark)
                <tr>
                    <td>{{ $mark->subject->name ?? 'Subject' }}</td>
                    <td>{{ number_format((float) $mark->marks, 2) }}</td>
                    <td>
                        @php
                            $score = (float) $mark->marks;
                        @endphp
                        {{ $score >= 80 ? 'A' : ($score >= 70 ? 'B' : ($score >= 60 ? 'C' : ($score >= 50 ? 'D' : ($score >= 40 ? 'E' : 'F')))) }}
                    </td>
                    <td>{{ $mark->teacher_comment ?? 'No comment' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center">
                        No examination marks have been entered yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="notice">
        <h3>Overall Performance</h3>
        <p>Total Marks: {{ $report['total'] }}</p>
        <p>Average Marks: {{ $report['average'] }}%</p>
        <p>Overall Grade: {{ $report['grade'] }}</p>
    </div>

    <div class="notice">
        <h3>Approval and Comments</h3>
        <p>Class Teacher: ____________________</p>
        <p>Academic Administrator: ____________________</p>
        <p>Headteacher: ____________________</p>
        <p>Parent/Guardian Signature: ____________________</p>
    </div>

</div>

</body>
</html>
