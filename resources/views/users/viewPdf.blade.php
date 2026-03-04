<!DOCTYPE html>
<html>
<head>
    <title>User Export</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h2>Clients List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Balance</th><th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->balance }}</td>
                <td>{{ \Carbon\Carbon::parse($user->created_at)->format('Y-m-d h:i:sa') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
