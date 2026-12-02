@extends('layouts.public')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="margin: 0 0 0.25rem 0; color: #0f294a;">Admin Dashboard</h1>
            <p style="margin: 0; color: #64748b;">Signed in as <strong>{{ auth()->user()->name }}</strong></p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Log Out</button>
        </form>
    </div>

    <div class="grid-cards">
        <div class="card" style="margin-bottom: 0;">
            <h2 style="margin-top: 0; color: #0f294a;">Manage Courses</h2>
            <p style="color: #64748b;">Add new IT courses, update credits/prerequisites, or remove courses.</p>
            <a href="{{ route('admin.courses.index') }}" class="btn">Open Courses</a>
        </div>

        <div class="card" style="margin-bottom: 0;">
            <h2 style="margin-top: 0; color: #0f294a;">Manage Staff</h2>
            <p style="color: #64748b;">Add new faculty members with profile photos or remove staff.</p>
            <a href="{{ route('admin.staff.index') }}" class="btn">Open Staff</a>
        </div>

        <div class="card" style="margin-bottom: 0;">
            <h2 style="margin-top: 0; color: #0f294a;">HOD Messages</h2>
            <p style="color: #64748b;">View student and visitor inquiries submitted through the contact form.</p>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-accent">View Messages</a>
        </div>
    </div>
@endsection


