<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>Edit Student Information</h1>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT') <input type="text" name="name" value="{{ $student->name }}" required>
        <input type="email" name="email" value="{{ $student->email }}" required>
        
        <button type="submit">Save Changes</button>
        <a href="{{ route('students.index') }}">Cancel</a>
    </form>
</body>
</html>