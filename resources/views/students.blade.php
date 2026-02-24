<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List | Bedrona</title>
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
            padding: 40px 24px;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.55) 0%, rgba(185, 28, 28, 0.45) 40%, rgba(249, 115, 22, 0.25) 75%, rgba(252, 211, 77, 0.18) 100%);
            z-index: -1;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }
        h1 {
            font-size: 1.75rem; 
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.02em;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.05s ease;
            border: none;
            font-family: inherit;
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
        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .alert-success {
            background: #ecfdf3;
            border: 1px solid #bbf7d0;
            color: #166534;
        }
        .card {
            background: rgba(255, 255, 255, 0.88);
            border-radius: 16px;
            border: 1px solid rgba(209, 213, 219, 0.8);
            overflow: hidden;
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.32);
            backdrop-filter: blur(10px);
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th {
            text-align: left;
            padding: 14px 18px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #4b5563;
            background: linear-gradient(90deg, rgba(240, 253, 250, 0.96), rgba(224, 242, 254, 0.96));
            border-bottom: 1px solid rgba(209, 213, 219, 0.9);
        }
        .table td {
            padding: 11px 18px;
            border-top: 1px solid rgba(209, 213, 219, 0.7);
            font-size: 0.95rem;
            color: #111827;
            background: rgba(255, 255, 255, 0.86);
        }
        .table tbody tr {
            transition: background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .table tbody tr:nth-child(even) td {
            background: rgba(249, 250, 251, 0.88);
        }
        .table tbody tr:hover td {
            background: rgba(219, 234, 254, 0.92);
            box-shadow: inset 0 1px 0 rgba(148, 163, 184, 0.25), inset 0 -1px 0 rgba(148, 163, 184, 0.25);
        }
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.82rem;
            font-weight: 500;
            border-radius: 999px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
            border: 1px solid transparent;
            font-family: inherit;
        }
        .btn-edit {
            background: #fef3c7;
            color: #b45309;
            border-color: #fcd34d;
        }
        .btn-edit:hover {
            background: #fde68a;
        }
        .btn-delete {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }
        .btn-delete:hover {
            background: #fee2e2;
        }
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #6b7280;
        }
        .empty-state p {
            font-size: 0.98rem;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Students List</h1>
            <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            @if ($students->isEmpty())
                <div class="empty-state">
                    <p>No students found.</p>
                    <a href="{{ route('students.create') }}" class="btn btn-primary">Add your first student</a>
                </div>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td>{{ $student->id }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->course }}</td>
                                <td>{{ $student->year_level }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('students.edit', $student->id) }}" class="btn-sm btn-edit">Edit</a>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this student?');">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>
