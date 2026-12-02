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
            @auth
                <a href="{{ route('students.index') }}">Students</a> |
                <a href="{{ route('courses.index') }}">Courses</a> |

                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}">Login</a> |
                <a href="{{ route('register') }}">Register</a>
            @endguest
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

