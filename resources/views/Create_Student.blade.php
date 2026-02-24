<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student | Bedrona</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: url("{{ asset('images/sunset-bg.png') }}") center/cover no-repeat fixed;
            min-height: 100vh;
            color: #111827;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 24px;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.55) 0%, rgba(185, 28, 28, 0.45) 40%, rgba(249, 115, 22, 0.25) 75%, rgba(252, 211, 77, 0.18) 100%);
            z-index: -1;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(209, 213, 219, 0.85);
            width: 100%;
            max-width: 460px;
            padding: 40px 36px;
            border-radius: 16px;
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.32);
            backdrop-filter: blur(10px);
        }
        h2 {
            text-align: center;
            margin-bottom: 28px;
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.02em;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            font-size: 0.95rem;
            font-family: inherit;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(248, 113, 22, 0.35);
        }
        input::placeholder {
            color: #9ca3af;
        }
        select option {
            background: #ffffff;
            color: #111827;
        }
        .btn {
            width: 100%;
            padding: 11px 14px;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: inherit;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.05s ease;
            border: none;
            text-decoration: none;
            text-align: center;
            display: block;
        }
        .btn-primary {
            background: #f97316;
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(185, 28, 28, 0.35);
        }
        .btn-primary:hover {
            background: #ea580c;
            box-shadow: 0 12px 26px rgba(185, 28, 28, 0.45);
            transform: translateY(-1px);
        }
        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
            margin-top: 12px;
        }
        .btn-secondary:hover {
            background: #e5e7eb;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }
        .alert-error ul {
            margin: 8px 0 0 18px;
        }
        .alert-success {
            background: #ecfdf3;
            border: 1px solid #bbf7d0;
            color: #166534;
        }
        .alert-success .btn {
            margin-top: 10px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #6b7280;
            font-size: 0.88rem;
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .back-link:hover {
            color: #166534;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add Student</h2>

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
                <a href="{{ route('students.index') }}" class="btn btn-secondary">View Students</a>
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter full name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="student@example.com" required>
            </div>

            <div class="form-group">
                <label>Course</label>
                <input type="text" name="course" value="{{ old('course') }}" placeholder="e.g. BS Information System" required>
            </div>

            <div class="form-group">
                <label>Year Level</label>
                <select name="year_level" required>
                    <option value="">Select Year</option>
                    <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                    <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                    <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                    <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Add Student</button>
        </form>

        <a href="{{ route('students.index') }}" class="back-link">← Back to list</a>
    </div>
</body>
</html>
