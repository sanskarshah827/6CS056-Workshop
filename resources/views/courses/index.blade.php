
<x-layouts.app title="Courses">
    <h1>All Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Add New Course
    </a>

    @if($courses->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->description }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </td>

                        <td>
                            <a href="{{ route('courses.show', $course) }}">View</a>

                            <a href="{{ route('courses.edit', $course) }}">Edit</a>

                            <x-delete-form
                                :action="route('courses.destroy', $course)"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No courses found.</p>
    @endif
</x-layouts.app>
