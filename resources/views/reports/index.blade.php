<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Academic Reports</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1e293b;
        }
        header {
            background: #102a43;
            color: white;
            padding: 25px 7%;
        }
        main {
            max-width: 1100px;
            margin: 35px auto;
            padding: 25px;
        }
        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 18px #0000000d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th { background: #f1f5f9; }
        a {
            background: #1769aa;
            color: white;
            padding: 9px 14px;
            text-decoration: none;
            border-radius: 6px;
        }
        .empty {
            padding: 25px;
            text-align: center;
            color: #64748b;
        }
    </style>
</head>
<body>
<header>
    <h1>Academic Reports Portal</h1>
    <p>Student academic performance management</p>
</header>

<main>
    <div class="panel">
        <h2>Student Reports</h2>

        <p>
@if(auth()->user()->role === 'admin')
            <a href="{{ route('approvals.index') }}"
               style="background:#102a43;">
                Academic Approval Dashboard
            </a>
@endif
        </p>
        <p>
@if(auth()->user()->role === 'teacher')
            <a href="{{ route('marks.create') }}">
                Enter Examination Marks
            </a>
@endif
        </p>
        <p>Select a student to view their academic report.</p>

        @if($students->count())
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>
                                {{ $student->name ?? 'Student' }}
                            </td>
                            <td>
                                <a href="{{ route('reports.show', $student->id) }}">
                                    View Report
                                </a>
                                    <a href="{{ route('reports.download', $student->id) }}" class="bg-red-600 text-white px-3 py-1 rounded ml-2">⬇ Download PDF</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                No registered students found.
            </div>
        @endif
    </div>
</main>
</body>
</html>
