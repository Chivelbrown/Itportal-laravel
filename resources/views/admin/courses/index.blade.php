@extends('layouts.public')

@section('title', 'Manage Courses — Admin')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">
        <div>
            <h1 style="margin: 0; color: #163254;">Manage Courses</h1>
            <p style="margin: 0; color: #64748b;">Create, edit, or delete IT department courses.</p>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="{{ route('admin.courses.create') }}" class="btn btn-accent">+ Add New Course</a>
            <a href="{{ route('dashboard') }}" class="btn">Back to Dashboard</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Credits</th>
                    <th>Prerequisites</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td><strong>{{ $course->code }}</strong></td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->credits }}</td>
                        <td>{{ $course->prerequisites ?: 'None' }}</td>
                        <td>{{ $course->description }}</td>
                        <td style="white-space: nowrap;">
                            <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" style="display:inline;" onsubmit="return confirm('Delete {{ $course->code }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
