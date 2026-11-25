
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Management System')</title>
</head>
<body>

    <header>
        <h1>Student Management System</h1>

        <nav>
            <a href="{{ route('students.index') }}">Students</a> |
            <a href="{{ route('courses.index') }}">Courses</a>
        </nav>
    </header>

    <hr>

    <main>
        @if(session('success'))
            <p style="color: green;">
                {{ session('success') }}
            </p>
        @endif

        @yield('content')
    </main>

    <hr>

    <footer>
        <p>&copy; {{ date('Y') }} Student Management System</p>
    </footer>

</body>
</html>
