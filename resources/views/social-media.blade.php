@extends('layouts.public')

@section('title', 'Social Media — UCC IT Portal')

@section('content')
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
            margin: 0 0 0.4rem 0;
            font-size: 1.25rem;
            color: #163254;
        }

        .social-card p {
            margin: 0 0 1rem 0;
            color: #64748b;
            font-size: 0.95rem;
        }

        .embed-frame-wrap {
            width: 100%;
            min-height: 420px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1rem;
            background: #f8fafc;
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
        <p style="margin: 0; color: #64748b;">View official University of the Commonwealth Caribbean feeds right inside the portal.</p>
    </div>

    <div class="social-embeds-grid">
        <!-- Official Facebook Page Plugin Embed -->
        <div class="social-card" style="border-top: 5px solid #1877f2;">
            <div>
                <h2>Facebook (@uccjamaica)</h2>
                <p>Campus news, student events, and official notices.</p>
                <div class="embed-frame-wrap">
                    <iframe
                        src="https://facebook.com"
                        width="100%"
                        height="420"
                        style="border:none;overflow:hidden"
                        scrolling="no"
                        frameborder="0"
                        allowfullscreen="true"
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                        title="UCC Official Facebook Feed">
                    </iframe>
                </div>
            </div>
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="social-btn btn-facebook">
                Open Facebook Page &rarr;
            </a>
        </div>

        <!-- Official X (Twitter) Timeline Embed -->
        <div class="social-card" style="border-top: 5px solid #0f1419;">
            <div>
                <h2>X / Twitter (@uccjamaica)</h2>
                <p>Real-time alerts and academic announcements.</p>
                <div class="embed-frame-wrap" style="padding: 0.5rem; overflow-y: auto; max-height: 420px;">
                    <a class="twitter-timeline" data-height="400" data-theme="light" href="https://twitter.com">
                        Tweets by uccjamaica
                    </a>
                    <script async src="https://twitter.com" charset="utf-8"></script>
                </div>
            </div>
            <a href="https://x.com" target="_blank" rel="noopener noreferrer" class="social-btn btn-x">
                Open X Profile &rarr;
            </a>
        </div>

        <!-- Official Instagram Profile Embed -->
        <div class="social-card" style="border-top: 5px solid #dc2743;">
            <div>
                <h2>Instagram (@uccjamaica)</h2>
                <p>Student life, graduation highlights, and campus moments.</p>
                <div class="embed-frame-wrap">
                    <iframe
                        src="https://instagram.com"
                        width="100%"
                        height="420"
                        frameborder="0"
                        scrolling="no"
                        allowtransparency="true"
                        title="UCC Official Instagram Feed">
                    </iframe>
                </div>
            </div>
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-btn btn-instagram">
                Open Instagram Profile &rarr;
            </a>
        </div>
    </div>
@endsection
