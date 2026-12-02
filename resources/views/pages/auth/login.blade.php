@extends('layouts.public')

@section('title', 'Staff Login — UCC IT Portal')

@section('content')
    <div class="card" style="max-width: 440px; margin: 2rem auto;">
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <h1 style="margin: 0 0 0.35rem 0; color: #0f294a; font-size: 1.5rem;">Staff Portal Login</h1>
            <p style="margin: 0; color: #64748b; font-size: 0.95rem;">
                Sign in with your administrator credentials to manage the department portal.
            </p>
        </div>

        @if (session('status'))
            <div class="alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 0.85rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem;">
                @foreach ($errors->all() as $error)
                    <p style="margin: 0.2rem 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="email"
                       placeholder="admin@itportal.com">
            </div>

            <div class="form-group">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <label for="password">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="font-size: 0.85rem; color: #0d9488; text-decoration: none;">
                            Forgot password?
                        </a>
                    @endif
                </div>
                <input id="password"
                       name="password"
                       type="password"
                       required
                       autocomplete="current-password"
                       placeholder="Enter your password">
            </div>

            <div style="margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                <input id="remember" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }} style="width: auto;">
                <label for="remember" style="margin: 0; font-weight: normal; color: #475569;">Remember me</label>
            </div>

            <button type="submit" class="btn" style="width: 100%; text-align: center; padding: 0.75rem;">
                Log In to Admin Area
            </button>
        </form>
    </div>
@endsection

