@extends('layouts.public')

@section('title', 'Social Media — UCC IT Portal')

@section('content')
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://facebook.net"></script>

    <style>
        .social-embeds-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .social-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 1.35rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }

        .social-card h2 {
            margin: 0 0 0.35rem 0;
            font-size: 1.25rem;
            color: #163254;
        }

        .social-card p.sub {
            margin: 0 0 1rem 0;
            color: #64748b;
            font-size: 0.95rem;
        }

        .embed-box {
            width: 100%;
            min-height: 360px;
            max-height: 430px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.85rem;
            margin-bottom: 1rem;
            background: #f8fafc;
        }

        .feed-preview-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #163254;
            border-radius: 6px;
            padding: 0.75rem 0.9rem;
            margin-bottom: 0.75rem;
            font-size: 0.92rem;
            color: #334155;
        }

        .feed-preview-item strong {
            display: block;
            color: #163254;
            margin-bottom: 0.25rem;
        }

        .social-btn {
            display: inline-block;
            text-align: center;
            color: #ffffff !important;
            font-weight: 700;
            text-decoration: none;
            padding: 0.65rem 1.1rem;
            border-radius: 8px;
        }

        .btn-facebook { background: #1877f2 !important; }
        .btn-x { background: #0f1419 !important; }
        .btn-instagram { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888) !important; }
    </style>

    <div style="margin-bottom: 1.5rem;">
        <h1 style="margin: 0 0 0.3rem 0; color: #163254;">UCC on Social Media</h1>
        <p style="margin: 0; color: #64748b;">Official University of the Commonwealth Caribbean (@uccjamaica) feeds and campus updates.</p>
    </div>

    <div class="social-embeds-grid">
        <!-- Official Facebook Page SDK Embed -->
        <div class="social-card" style="border-top: 5px solid #1877f2;">
            <div>
                <h2>Facebook (@uccjamaica)</h2>
                <p class="sub">Campus news, student events, and official notices.</p>
                <div class="embed-box">
                    <div class="fb-page"
                         data-href="https://facebook.com"
                         data-tabs="timeline"
                         data-width="340"
                         data-height="360"
                         data-small-header="true"
                         data-adapt-container-width="true"
                         data-hide-cover="false"
                         data-show-facepile="false">
                        <blockquote cite="https://facebook.com" class="fb-xfbml-parse-ignore">
                            <div class="feed-preview-item">
                                <strong>University of the Commonwealth Caribbean</strong>
                                Follow official campus announcements, orientation schedules, and IT Department workshops on Facebook.
                            </div>
                            <div class="feed-preview-item">
                                <strong>Spring &amp; Fall Intake Updates</strong>
                                Admissions advisement and Student Loan Bureau (SLB) guidance now open for prospective IT students.
                            </div>
                        </blockquote>
                    </div>
                </div>
            </div>
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="social-btn btn-facebook">
                View Official Facebook &rarr;
            </a>
        </div>

        <!-- Official X (Twitter) Timeline Embed -->
        <div class="social-card" style="border-top: 5px solid #0f1419;">
            <div>
                <h2>X / Twitter (@uccjamaica)</h2>
                <p class="sub">Real-time alerts and academic announcements.</p>
                <div class="embed-box">
                    <a class="twitter-timeline" data-height="360" data-theme="light" href="https://twitter.com">
                        <div class="feed-preview-item">
                            <strong>@uccjamaica &bull; Official Updates</strong>
                            Real-time exam timetables, campus notices, and Department of Information Technology tech talks.
                        </div>
                        <div class="feed-preview-item">
                            <strong>@uccjamaica &bull; Student Support</strong>
                            Need help with registration or Aeorion SMS? Reach out to the IT Help Desk or Department Office.
                        </div>
                    </a>
                    <script async src="https://twitter.com" charset="utf-8"></script>
                </div>
            </div>
            <a href="https://x.com" target="_blank" rel="noopener noreferrer" class="social-btn btn-x">
                View Official X Profile &rarr;
            </a>
        </div>

        <!-- Official Instagram Blockquote Embed -->
        <div class="social-card" style="border-top: 5px solid #dc2743;">
            <div>
                <h2>Instagram (@uccjamaica)</h2>
                <p class="sub">Student life, graduation highlights, and campus moments.</p>
                <div class="embed-box">
                    <blockquote class="instagram-media"
                                data-instgrm-permalink="https://instagram.com"
                                data-instgrm-version="14"
                                style="background:#FFF; border:0; border-radius:6px; margin:0 auto; max-width:100%; width:100%;">
                        <div class="feed-preview-item" style="border-left-color: #dc2743;">
                            <strong>@uccjamaica on Instagram</strong>
                            Explore campus life at 17 Worthington Avenue, graduation ceremonies, and student club highlights.
                        </div>
                        <div class="feed-preview-item" style="border-left-color: #dc2743;">
                            <strong>IT Department Showcase</strong>
                            Student software projects, hackathons, and networking labs across UCC campuses.
                        </div>
                    </blockquote>
                    <script async src="https://instagram.com"></script>
                </div>
            </div>
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-btn btn-instagram">
                View Official Instagram &rarr;
            </a>
        </div>
    </div>
@endsection
