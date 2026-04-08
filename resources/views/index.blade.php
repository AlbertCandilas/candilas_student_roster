<!DOCTYPE html>
<html>
<head>
    <title>Student Roster</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>Student Roster</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <button type="submit">Add to Roster</button>
    </form>

    <hr>

    <table border="1" cellpadding="10" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->email }}</td>
                <td>
                    <a href="{{ route('students.edit', $s->id) }}">Edit</a>

                    <form action="{{ route('students.destroy', $s->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" style="color:red;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>