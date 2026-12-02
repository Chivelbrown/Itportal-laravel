@extends('layouts.public')

@section('title', 'Faculty & Staff Directory')

@section('content')
    <div style="margin-bottom: 1.25rem;">
        <h1 style="margin: 0 0 0.25rem 0; color: #0f294a;">Faculty &amp; Staff Directory</h1>
        <p style="margin: 0; color: #64748b;">Tap a phone number or email address to contact department faculty directly.</p>
    </div>

    <div class="grid-cards">
        @forelse ($staff as $member)
            <article class="card" style="text-align: center; margin-bottom: 0;">
                @if ($member->photo)
                    <img src="/storage/{{ $member->photo }}"
                         alt="Photo of {{ $member->name }}"
                         style="width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 3px solid #0f294a; margin-bottom: 0.75rem;">
                @endif

                <h2 style="margin: 0 0 0.2rem 0; font-size: 1.15rem; color: #0f294a;">{{ $member->name }}</h2>
                <p style="margin: 0 0 0.85rem 0; font-weight: 600; color: #0d9488; font-size: 0.9rem;">{{ $member->position }}</p>

                <div style="display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.92rem;">
                    <a href="tel:{{ $member->phone }}" style="color: #1e293b; text-decoration: none;">📞 {{ $member->phone }}</a>
                    <a href="mailto:{{ $member->email }}" style="color: #0f294a; font-weight: 600;">✉ {{ $member->email }}</a>
                </div>
            </article>
        @empty
            <p>No staff members found.</p>
        @endforelse
    </div>
@endsection
