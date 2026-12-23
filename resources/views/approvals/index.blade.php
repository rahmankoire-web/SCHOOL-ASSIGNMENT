<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Academic Approval Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #172b4d;
        }
        header {
            background: #102a43;
            color: white;
            padding: 25px 7%;
        }
        main {
            max-width: 1100px;
            margin: 35px auto;
            padding: 20px;
        }
        .panel {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th { background: #eaf0f6; }
        button {
            background: #1769aa;
            color: white;
            border: 0;
            padding: 9px 12px;
            border-radius: 5px;
            cursor: pointer;
        }
        .success {
            background: #dcfce7;
            padding: 12px;
        }
        .status {
            font-weight: bold;
        }
    </style>
</head>
<body>

<header>
    <h1>Academic Approval Dashboard</h1>
    <p>Student examination and report approval management</p>
</header>

<main>
    <div class="panel">
        <h2>Examination Approval Records</h2>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Marks</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse($marks as $mark)
                <tr>
                    <td>{{ $mark->student->name ?? 'Student' }}</td>
                    <td>{{ $mark->subject->name ?? 'Subject' }}</td>
                    <td>{{ $mark->marks }}</td>
                    <td class="status">
                        {{ ucfirst(str_replace('_', ' ', $mark->approval_status)) }}
                    </td>
                    <td>
                        @if(auth()->user()->role === 'teacher' && $mark->approval_status === 'pending')
                            <form method="POST" action="{{ route('approvals.submit', $mark->id) }}">
                                @csrf
                                <button type="submit">Submit</button>
                            </form>
                        @elseif(auth()->user()->role === 'academic_admin' && $mark->approval_status === 'submitted')
                            <form method="POST" action="{{ route('approvals.academic', $mark->id) }}">
                                @csrf
                                <button type="submit">Academic Approve</button>
                            </form>
                        @elseif(auth()->user()->role === 'headteacher' && $mark->approval_status === 'academic_approved')
                            <form method="POST" action="{{ route('approvals.headteacher', $mark->id) }}">
                                @csrf
                                <button type="submit">Final Approve</button>
                            </form>
                        @else
                            No action
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No examination records available.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
