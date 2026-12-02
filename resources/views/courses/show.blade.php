@extends('layouts.public')

@section('title', $course->code . ' — ' . $course->name)

@section('content')
<div class="card">
    <h1 style="color: var(--primary); margin-top: 0;">{{ $course->code }} — {{ $course->name }}</h1>

    <p><strong>Credits:</strong> {{ $course->credits }}</p>
    <p><strong>Prerequisites:</strong> {{ $course->prerequisites ?: 'None' }}</p>
    <p>{{ $course->description }}</p>

    <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="{{ route('courses.index') }}" class="btn">&larr; Back to Courses</a>
        <a href="{{ route('admissions') }}" class="btn btn-accent">Apply for Admissions</a>
    </div>
</div>
@endsection
