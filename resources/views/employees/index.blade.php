<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #4CAF50; color: white; }
        .btn { background: #4CAF50; color: white; padding: 5px 10px; text-decoration: none; display: inline-block; margin: 2px; }
        .nav { background: #333; padding: 10px; margin-bottom: 20px; }
        .nav a { color: white; text-decoration: none; margin-right: 15px; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="/employees">Employees</a>
        <a href="/payslips">Payslips</a>
    </div>
    <h1>Employees</h1>
    @if(session('success'))
        <div style="background: green; color: white; padding: 10px;">{{ session('success') }}</div>
    @endif
    <a href="/employees/create" class="btn">Add Employee</a>
    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Designation</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($employees as $emp)
            <tr>
                <td>{{ $emp->employee_id }}</td>
                <td>{{ $emp->name }}</td>
                <td>{{ $emp->designation }}</td>
                <td>
                    <a href="/payslips/create?employee_id={{ $emp->id }}">Generate Payslip</a>
                    <a href="/employees/{{ $emp->id }}/edit">Edit</a>
                    <form action="/employees/{{ $emp->id }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>