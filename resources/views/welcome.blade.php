@extends('layouts.public')

@section('title', 'Home — UCC IT Department Portal')

@section('content')
    <section class="card" style="border-left: 5px solid #163254;">
        <h2 style="margin: 0 0 0.5rem 0; color: #163254; font-size: 1.5rem;">Welcome to the UCC IT Department Portal</h2>
        <p style="margin: 0 0 1.25rem 0; color: #475569; font-size: 1.02rem;">
            Explore accredited Information Technology courses, connect with department faculty and staff, and review UCC admissions requirements.
        </p>
        <a href="{{ route('courses.index') }}" class="btn">Browse IT Courses &rarr;</a>
    </section>

    <section>
        <h2 style="margin: 0 0 1rem 0; color: #163254; font-size: 1.3rem;">Explore the Department</h2>

        <div class="grid-cards">
            <a href="{{ route('staff.index') }}" class="feature-card">
                <div>
                    <h3>Faculty &amp; Staff</h3>
                    <p>View lecturer profiles, office roles, phone numbers, and direct email contacts.</p>
                </div>
                <span class="card-link">Meet the Staff &rarr;</span>
            </a>

            <a href="{{ route('courses.index') }}" class="feature-card">
                <div>
                    <h3>Course Catalogue</h3>
                    <p>Browse all 10 IT department courses with credit hours, prerequisites, and descriptions.</p>
                </div>
                <span class="card-link">View Courses &rarr;</span>
            </a>

            <a href="{{ route('admissions') }}" class="feature-card">
                <div>
                    <h3>Admissions</h3>
                    <p>Check minimum university entry criteria, subject requirements, and apply online.</p>
                </div>
                <span class="card-link">Admissions Info &rarr;</span>
            </a>

            <a href="{{ route('social-media') }}" class="feature-card">
                <div>
                    <h3>Social Media</h3>
                    <p>Follow and view live updates from UCC on Facebook, X (Twitter), and Instagram.</p>
                </div>
                <span class="card-link">View Social Feeds &rarr;</span>
            </a>

            <a href="{{ route('contact.create') }}" class="feature-card">
                <div>
                    <h3>Contact the HOD</h3>
                    <p>Send a direct inquiry or feedback message to the Head of the IT Department.</p>
                </div>
                <span class="card-link">Send a Message &rarr;</span>
            </a>
        </div>
    </section>
@endsection
