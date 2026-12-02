@extends('layouts.public')

@section('title', 'Manage Staff — Admin')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">
        <div>
            <h1 style="margin: 0; color: #163254;">Manage Staff</h1>
            <p style="margin: 0; color: #64748b;">Add new faculty members or remove existing staff.</p>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="{{ route('admin.staff.create') }}" class="btn btn-accent">+ Add Staff Member</a>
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
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($staff as $member)
                    <tr>
                        <td>
                            @if ($member->photo)
                                <img src="/storage/{{ $member->photo }}" alt="{{ $member->name }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 50%;">
                            @endif
                        </td>
                        <td><strong>{{ $member->name }}</strong></td>
                        <td>{{ $member->position }}</td>
                        <td>{{ $member->phone }}</td>
                        <td>{{ $member->email }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.staff.destroy', $member) }}" onsubmit="return confirm('Delete {{ $member->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No staff members found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
