@extends('layouts.public')

@section('title', 'Edit Course — Admin')

@section('content')
    <div class="card" style="max-width: 550px; margin: 0 auto;">
        <h1 style="margin-top: 0; color: #163254;">Edit Course: {{ $course->code }}</h1>

        <form method="POST" action="{{ route('admin.courses.update', $course) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="code">Course Code</label>
                <input id="code" name="code" type="text" maxlength="6" value="{{ old('code', $course->code) }}" required>
                @error('code') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="name">Course Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $course->name) }}" required>
                @error('name') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="credits">Credits</label>
                <input id="credits" name="credits" type="number" min="1" max="6" value="{{ old('credits', $course->credits) }}" required>
                @error('credits') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="prerequisites">Prerequisites (Optional)</label>
                <input id="prerequisites" name="prerequisites" type="text" value="{{ old('prerequisites', $course->prerequisites) }}">
                @error('prerequisites') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required>{{ old('description', $course->description) }}</textarea>
                @error('description') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button type="submit" class="btn btn-accent">Update Course</button>
                <a href="{{ route('admin.courses.index') }}" class="btn">Cancel</a>
            </div>
        </form>
    </div>
@endsection
