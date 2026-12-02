@extends('layouts.public')

@section('title', 'HOD Contact Messages — Admin')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">
        <div>
            <h1 style="margin: 0; color: #163254;">Contact the HOD — Messages</h1>
            <p style="margin: 0; color: #64748b;">Submissions from the public contact form (newest first).</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn">Back to Dashboard</a>
    </div>

    @forelse ($messages as $msg)
        <article class="card">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.5rem;">
                <h2 style="margin: 0; font-size: 1.15rem; color: #163254;">{{ $msg->subject }}</h2>
                <span style="font-size: 0.85rem; color: #64748b;">{{ $msg->created_at->format('M d, Y h:i A') }}</span>
            </div>
            <p style="margin: 0 0 0.75rem 0; font-size: 0.92rem; color: #0d9488; font-weight: 600;">
                From: {{ $msg->name }} (<a href="mailto:{{ $msg->email }}" style="color: #163254;">{{ $msg->email }}</a>)
            </p>
            <p style="margin: 0; color: #1e293b;">{{ $msg->message }}</p>
        </article>
    @empty
        <div class="card">
            <p style="margin: 0;">No messages have been submitted yet.</p>
        </div>
    @endforelse
@endsection
