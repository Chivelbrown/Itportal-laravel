@extends('layouts.public')

@section('title', 'Contact the HOD â€” UCC IT Portal')

@section('content')
    <style>
        .contact-box {
            display: block;
            width: 100%; max-width: 580px;
            margin: 2rem auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-top: 5px solid #163254;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
        }

        .contact-field {
            margin-bottom: 1rem;
        }

        .contact-field input,
        .contact-field textarea {
            background-color: #f8fafc;
            border: 1.5px solid #cbd5e1;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .contact-field input:hover,
        .contact-field textarea:hover {
            background-color: #e0f2fe;
            border-color: #163254;
        }

        .contact-field input:focus,
        .contact-field textarea:focus {
            outline: none;
            background-color: #e6f7f5;
            border-color: #0d9488;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.22);
        }

        .contact-submit {
            width: 100%;
            background: #163254;
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            padding: 0.7rem 1.25rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .contact-submit:hover {
            background-color: #0d9488;
            transform: translateY(-1px);
        }
    </style>

    <div class="contact-box">
        <h1 style="margin: 0 0 0.3rem 0; color: #163254; font-size: 1.45rem;">Contact the Head of Department</h1>
        <p style="margin: 0 0 1.1rem 0; color: #64748b; font-size: 0.92rem;">
            Send your inquiry directly to the HOD.
        </p>

        @if (session('success'))
            <div class="alert-success" role="status">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}">
            @csrf

            <div class="contact-field">
                <label for="name">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Enter your name" required>
                @error('name')
                    <p style="color: #dc2626; margin: 0.25rem 0 0; font-size: 0.88rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="contact-field">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                @error('email')
                    <p style="color: #dc2626; margin: 0.25rem 0 0; font-size: 0.88rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="contact-field">
                <label for="subject">Subject</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="e.g. Course Question" required>
                @error('subject')
                    <p style="color: #dc2626; margin: 0.25rem 0 0; font-size: 0.88rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="contact-field">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="4" placeholder="Write your message..." required>{{ old('message') }}</textarea>
                @error('message')
                    <p style="color: #dc2626; margin: 0.25rem 0 0; font-size: 0.88rem;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="contact-submit">Send Message</button>
        </form>
    </div>
@endsection

