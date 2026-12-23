<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enter Examination Marks</title>
    <style>
        body {
            margin: 0;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            color: #172b4d;
        }
        header {
            background: #102a43;
            color: white;
            padding: 25px 7%;
        }
        main {
            max-width: 750px;
            margin: 35px auto;
            padding: 25px;
        }
        .panel {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 18px #0001;
        }
        label {
            display: block;
            margin-top: 17px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        button {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            background: #1769aa;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
        }
        .success {
            background: #dcfce7;
            padding: 12px;
            border-radius: 6px;
        }
        .error {
            color: #b91c1c;
            font-size: 13px;
        }
    </style>
</head>
<body>
<header>
    <h1>Examination Management</h1>
    <p>Student Academic Marks Entry</p>
</header>

<main>
<div class="panel">
    <h2>Enter Student Marks</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('marks.store') }}">
        @csrf

        <label>Student</label>
        <select name="student_id" required>
            <option value="">Select Student</option>
            @foreach($students as $student)
                <option value="{{ $student->id }}">
                    {{ $student->name ?? 'Student '.$student->id }}
                </option>
            @endforeach
        </select>

        <label>Subject</label>
        <select name="subject_id" required>
            <option value="">Select Subject</option>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}">
                    {{ $subject->name ?? 'Subject '.$subject->id }}
                </option>
            @endforeach
        </select>

        <label>Assessment Name</label>
        <input type="text" name="assessment_name"
               value="End of Term" required>

        <label>Marks (Out of 100)</label>
        <input type="number" name="marks"
               min="0" max="100" step="0.01" required>

        <label>Academic Term</label>
        <select name="term" required>
            <option value="">Select Term</option>
            <option>Term 1</option>
            <option>Term 2</option>
            <option>Term 3</option>
        </select>

        <label>Academic Year</label>
        <input type="number" name="academic_year"
               min="2000" max="2100"
               value="{{ date('Y') }}" required>

        <label>Teacher's Comment</label>
        <textarea name="teacher_comment" rows="4"></textarea>

        <button type="submit">Save Examination Marks</button>
    </form>
</div>
</main>
</body>
</html>
