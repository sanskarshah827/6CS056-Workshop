<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

    <h1>Student Details</h1>

    <p><strong>ID:</strong> {{ $student->id }}</p>

    <p><strong>Name:</strong> {{ $student->name }}</p>

    <p><strong>Email:</strong> {{ $student->email }}</p>

    <p><strong>Course:</strong> {{ $student->course }}</p>

    <p><strong>Phone:</strong> {{ $student->phone ?? 'N/A' }}</p>

    <p><strong>Address:</strong> {{ $student->address ?? 'N/A' }}</p>

    <p>
        <strong>Date of Birth:</strong>
        {{ $student->date_of_birth?->format('Y-m-d') ?? 'N/A' }}
    </p>

    <p><strong>Age:</strong> {{ $student->age ?? 'N/A' }}</p>

    <a href="{{ route('students.index') }}">Back to Students</a>

    |

    <a href="{{ route('students.edit', $student->id) }}">Edit Student</a>

</body>
</html>
