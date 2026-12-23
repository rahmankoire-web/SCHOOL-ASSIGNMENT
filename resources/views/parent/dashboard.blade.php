<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parent Portal</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #172033;
        }
        header {
            background: #12345a;
            color: white;
            padding: 25px;
        }
        main {
            max-width: 950px;
            margin: 35px auto;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 22px;
            margin-bottom: 16px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }
        a {
            display: inline-block;
            background: #12345a;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>
<header>
    <h1>Parent Portal</h1>
    <p>Welcome, {{ auth()->user()->name }}</p>
</header>

<main>
    <h2>My Children</h2>

    @forelse($students as $student)
        <div class="card">
            <h3>{{ $student->name }}</h3>
            <p>Admission Number: {{ $student->admission_number }}</p>
            <a href="{{ url('/reports/' . $student->id) }}">View Academic Report</a>
        </div>
    @empty
        <div class="card">
            <p>No student has been linked to your parent account yet.</p>
            <p>Please contact the school administrator.</p>
        </div>
    @endforelse
</main>
</body>
</html>
