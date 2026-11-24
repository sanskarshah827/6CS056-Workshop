<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>
    <h1>Student List</h1>

    @foreach($students as $student)
        <p>{{ $student->name }} - {{ $student->email }} - {{ $student->course }}</p>
    @endforeach
</body>
</html>
