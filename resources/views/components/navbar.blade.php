
<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">
        Training Institute
    </a>

    <div>
        <a href="{{ route('students.index') }}"
           class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        </a>

        <a href="{{ route('courses.index') }}"
           class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>

        @auth
            @if(auth()->user()->role === 'admin')
                <span style="color: #ffd700; font-weight: bold; margin-left: 10px;">
                    Admin ({{ auth()->user()->name }})
                </span>
            @else
                <span style="margin-left: 10px;">
                    {{ auth()->user()->name }}
                </span>
            @endif

            <form method="POST"
                  action="{{ route('logout') }}"
                  style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </div>
</nav>
