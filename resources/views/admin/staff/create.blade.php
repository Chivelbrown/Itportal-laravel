@extends('layouts.public')

@section('title', 'Add Staff Member — Admin')

@section('content')
    <div class="card" style="max-width: 550px; margin: 0 auto;">
        <h1 style="margin-top: 0; color: #163254;">Add Staff Member</h1>

        <form method="POST" action="{{ route('admin.staff.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required>
                @error('name') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="position">Position / Title</label>
                <input id="position" name="position" type="text" value="{{ old('position') }}" required>
                @error('position') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required>
                @error('phone') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                @error('email') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="photo">Profile Photo (JPG or PNG, max 2MB)</label>
                <input id="photo" name="photo" type="file" accept="image/png,image/jpeg" required>
                @error('photo') <p style="color:#dc2626; margin:0.25rem 0 0;">{{ $message }}</p> @enderror
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button type="submit" class="btn btn-accent">Save Staff Member</button>
                <a href="{{ route('admin.staff.index') }}" class="btn">Cancel</a>
            </div>
        </form>
    </div>
@endsection
