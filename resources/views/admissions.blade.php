@extends('layouts.public')

@section('title', 'Admissions — UCC IT Portal')

@section('content')
    <div class="card" style="max-width: 780px; margin: 1.5rem auto; border-top: 5px solid #163254;">
        <h1 style="margin: 0 0 0.5rem 0; color: #163254; font-size: 1.65rem;">IT Department Admissions</h1>
        <p style="margin: 0 0 1.25rem 0; color: #475569; font-size: 1.02rem;">
            Start your journey in Information Technology at the University of the Commonwealth Caribbean (UCC).
        </p>

        <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #0d9488; border-radius: 8px; padding: 1.15rem 1.25rem; margin-bottom: 1.5rem;">
            <h2 style="margin: 0 0 0.5rem 0; color: #163254; font-size: 1.15rem;">Entry Requirements</h2>
            <p style="margin: 0 0 0.65rem 0; color: #334155;">
                Applicants must satisfy the University's minimum matriculation standards along with the secondary-school subject requirements for the Information Technology Department:
            </p>
            <ul style="margin: 0; padding-left: 1.25rem; color: #334155; line-height: 1.7;">
                <li>At least five (5) CSEC/CXC subjects (Grades I–III) or GCE O'Level equivalents, including <strong>English Language</strong> and <strong>Mathematics</strong>.</li>
                <li>Passes in <strong>Information Technology</strong> or <strong>Computer Science</strong> are strongly recommended.</li>
                <li>Mature entry and transfer pathways are available for applicants with relevant industry experience or prior tertiary credits.</li>
            </ul>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.85rem; align-items: center;">
            <a href="https://ucc.edu.jm" target="_blank" rel="noopener noreferrer" class="btn btn-accent" style="font-size: 1.05rem; padding: 0.75rem 1.5rem;">
                Apply to UCC Online &rarr;
            </a>
            <a href="{{ route('courses.index') }}" class="btn">
                View IT Courses
            </a>
        </div>
    </div>
@endsection
