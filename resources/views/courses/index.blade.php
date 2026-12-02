@extends('layouts.public')

@section('title', 'IT Department Courses')

@section('content')
    <div style="margin-bottom: 1.25rem;">
        <h1 style="margin: 0 0 0.25rem 0; color: #0f294a;">Department Courses</h1>
        <p style="margin: 0; color: #64748b;">Select any course below to view full syllabus details and prerequisites.</p>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th>Credits</th>
                    <th>Prerequisites</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td><strong>{{ $course->code }}</strong></td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->credits }}</td>
                        <td>{{ $course->prerequisites ?: 'None' }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm">View Course</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
