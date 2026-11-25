<!DOCTYPE html>
<html>
<head>
    <title>Add New Student</title>
</head>
<body>

    <h1>Add New Student</h1>

    <a href="{{ route('students.index') }}">Back to Students</a>

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <p>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </p>

        <p>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </p>

        <p>
            <label>Course:</label><br>
            <input type="text" name="course" value="{{ old('course') }}" required>
        </p>

        <p>
            <label>Phone:</label><br>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </p>

        <p>
            <label>Address:</label><br>
            <textarea name="address">{{ old('address') }}</textarea>
        </p>

        <p>
            <label>Date of Birth:</label><br>
            <input type="date" name="date_of_birth"
                   value="{{ old('date_of_birth') }}">
        </p>

        <button type="submit">Save Student</button>

    </form>

</body>
</html>

