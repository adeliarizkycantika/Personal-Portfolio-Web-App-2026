@php
    $displayName = $profile?->name ?? 'Adelia Rizky Cantika';
    $firstName = explode(' ', trim($displayName))[0] ?? $displayName;
    $displayBio = $profile?->bio ?? 'Saya adalah Fullstack Developer';
    $displayEmail = $profile?->email ?? 'adeliarizkycantikaa@gmail.com';
    $displayPhone = $profile?->phone ?? '081617641959';
    $displayLocation = $profile?->location ?? 'Tangerang, Indonesia';

    $fallbackSkills = collect([
        ['name' => 'Laravel', 'category' => 'Backend', 'level' => 90],
        ['name' => 'Filament V3', 'category' => 'Admin Panel', 'level' => 85],
        ['name' => 'Livewire', 'category' => 'Frontend', 'level' => 82],
        ['name' => 'Blade', 'category' => 'Frontend', 'level' => 88],
        ['name' => 'MariaDB', 'category' => 'Database', 'level' => 80],
        ['name' => 'Docker', 'category' => 'DevOps', 'level' => 75],
    ]);

    $displaySkills = ($skills ?? collect())->isNotEmpty() ? $skills : $fallbackSkills;

    $designProject = ($featuredProjects ?? collect())->firstWhere('title', 'Website Portofolio Personal')
        ?? ($featuredProjects ?? collect())->firstWhere('title', 'ProjectM')
        ?? ($featuredProjects ?? collect())->first();

    $staticErdPath = public_path('images/diagrams/portfolio-erd.png');
    $staticFlowchartPath = public_path('images/diagrams/meal-plan-flowchart.png');

    $staticErdUrl = file_exists($staticErdPath)
        ? asset('images/diagrams/portfolio-erd.png')
        : null;

    $staticFlowchartUrl = file_exists($staticFlowchartPath)
        ? asset('images/diagrams/meal-plan-flowchart.png')
        : null;

    $erdUrl = $designProject?->erd_image_url
        ?? $designProject?->diagram_png_url
        ?? $staticErdUrl;

    $flowchartUrl = $designProject?->flowchart_image_url
        ?? $staticFlowchartUrl;
@endphp

<style>
    .design-showcase-section {
        margin-top: 72px;
        padding: 64px;
        border-radius: 34px;
        background:
            radial-gradient(circle at 12% 0%, rgba(36, 87, 214, .08), transparent 24%),
            radial-gradient(circle at 88% 12%, rgba(36, 87, 214, .10), transparent 26%),
            linear-gradient(180deg, #f4f6ff 0%, #ffffff 100%);
        border: 1px solid rgba(220, 230, 245, .95);
        box-shadow: 0 24px 60px rgba(16, 24, 40, .08);
    }

    .design-showcase-header {
        max-width: 760px;
        margin: 0 auto 36px;
        text-align: center;
    }

    .design-showcase-header .eyebrow {
        margin-bottom: 14px;
    }

    .design-showcase-header h2 {
        margin: 0;
        color: var(--text);
        font-size: clamp(34px, 4.4vw, 48px);
        line-height: 1.08;
        letter-spacing: -1.8px;
    }

    .design-showcase-header p {
        max-width: 690px;
        margin: 14px auto 0;
        color: var(--muted);
        font-size: 15px;
        line-height: 1.7;
    }

    .design-showcase-grid {
        display: grid;
        grid-template-columns: .78fr 1.22fr;
        gap: 26px;
        align-items: stretch;
    }

    .design-card {
        overflow: hidden;
        border-radius: 28px;
        background: rgba(255, 255, 255, .97);
        border: 1px solid rgba(220, 230, 245, .98);
        box-shadow: 0 18px 42px rgba(16, 24, 40, .08);
    }

    .design-info-card {
        padding: 30px;
    }

    .design-info-card h3 {
        margin: 22px 0 18px;
        color: var(--text);
        font-size: 34px;
        line-height: 1.08;
        letter-spacing: -1.3px;
    }

    .design-description {
        margin: 0 0 26px;
        color: var(--muted);
        font-size: 18px;
        line-height: 1.65;
        font-weight: 600;
    }

    .design-points {
        display: grid;
        gap: 14px;
    }

    .design-point {
        display: grid;
        grid-template-columns: 48px 1fr;
        gap: 16px;
        align-items: center;
        padding: 16px 18px;
        border-radius: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .design-point-number {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        color: #ffffff;
        background: linear-gradient(135deg, var(--primary), #1d4ed8);
        font-size: 17px;
        font-weight: 950;
    }

    .design-point p {
        margin: 0;
        color: #334155;
        font-size: 17px;
        line-height: 1.45;
        font-weight: 850;
    }

    .diagram-stack-vertical {
        display: grid;
        gap: 22px;
    }

    .diagram-card-head {
        min-height: 64px;
        padding: 18px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        border-bottom: 1px solid rgba(220, 230, 245, .95);
        background: linear-gradient(180deg, rgba(248, 250, 255, .98), rgba(255, 255, 255, .98));
    }

    .diagram-title-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .diagram-icon {
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        color: var(--primary);
        flex: 0 0 auto;
    }

    .diagram-card-head h3 {
        margin: 0;
        color: var(--text);
        font-size: 18px;
        line-height: 1.25;
    }

    .diagram-pill {
        padding: 7px 11px;
        border-radius: 999px;
        color: var(--primary);
        background: var(--primary-soft);
        font-size: 11px;
        font-weight: 950;
        white-space: nowrap;
    }

    .diagram-preview {
        padding: 20px;
    }

    .diagram-canvas {
        width: 100%;
        min-height: 280px;
        padding: 18px;
        display: grid;
        place-items: center;
        overflow: hidden;
        border-radius: 20px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .diagram-canvas img {
        width: 100%;
        max-height: 360px;
        object-fit: contain;
        display: block;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 10px 22px rgba(16, 24, 40, .08);
    }

    .flowchart-canvas {
        min-height: 170px;
        overflow-x: auto;
        justify-content: start;
    }

    .flowchart-canvas img {
        min-width: 760px;
        max-height: 135px;
        box-shadow: none;
    }

    .diagram-empty-clean {
        width: 100%;
        min-height: 220px;
        display: grid;
        place-items: center;
        padding: 24px;
        text-align: center;
        color: var(--muted);
        font-size: 14px;
        font-weight: 800;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
        background: #ffffff;
    }

    .home-contact-section {
        margin-top: 72px;
        padding: 80px 64px;
        border-radius: 34px;
        background:
            radial-gradient(circle at 8% 18%, rgba(36, 87, 214, .08), transparent 24%),
            radial-gradient(circle at 92% 10%, rgba(36, 87, 214, .07), transparent 26%),
            linear-gradient(180deg, #f7f8ff 0%, #ffffff 100%);
        border: 1px solid rgba(220, 230, 245, .95);
        box-shadow: 0 24px 60px rgba(16, 24, 40, .08);
        scroll-margin-top: 120px;
    }

    .home-contact-grid {
        display: grid;
        grid-template-columns: .95fr 1.05fr;
        gap: 78px;
        align-items: start;
    }

    .home-contact-copy {
        padding-top: 8px;
    }

    .home-contact-kicker {
        margin-bottom: 12px;
        color: var(--primary);
        font-size: 15px;
        font-weight: 950;
        letter-spacing: .6px;
        text-transform: uppercase;
    }

    .home-contact-copy h2 {
        margin: 0;
        color: var(--text);
        font-size: clamp(38px, 5vw, 54px);
        line-height: 1.08;
        letter-spacing: -1.8px;
    }

    .home-contact-copy p {
        max-width: 610px;
        margin: 28px 0 0;
        color: #667085;
        font-size: 19px;
        line-height: 1.55;
    }

    .home-contact-info-list {
        display: grid;
        gap: 30px;
        margin-top: 44px;
    }

    .home-contact-info-item {
        display: grid;
        grid-template-columns: 56px 1fr;
        gap: 18px;
        align-items: center;
    }

    .home-contact-info-icon {
        width: 56px;
        height: 56px;
        display: grid;
        place-items: center;
        border-radius: 999px;
        color: var(--primary);
        background: #dfe8ff;
    }

    .home-contact-info-icon svg {
        width: 25px;
        height: 25px;
    }

    .home-contact-info-item small {
        display: block;
        margin-bottom: 2px;
        color: #667085;
        font-size: 16px;
        font-weight: 800;
    }

    .home-contact-info-item strong,
    .home-contact-info-item a {
        display: block;
        color: var(--text);
        font-size: 19px;
        font-weight: 600;
        line-height: 1.35;
        word-break: break-word;
    }

    .home-contact-form-card {
        padding: 36px;
        border-radius: 28px;
        background: #ffffff;
        border: 1px solid rgba(220, 230, 245, .98);
        box-shadow: 0 20px 52px rgba(16, 24, 40, .08);
    }

    .home-contact-form-group {
        margin-bottom: 22px;
    }

    .home-contact-form-label {
        display: block;
        margin-bottom: 8px;
        color: var(--text);
        font-size: 16px;
        font-weight: 850;
    }

    .home-contact-form-input,
    .home-contact-form-textarea {
        width: 100%;
        border: 1px solid #d8deea;
        background: #fbfcff;
        color: var(--text);
        outline: none;
        transition: .2s ease;
        font-size: 18px;
        font-weight: 500;
    }

    .home-contact-form-input {
        height: 58px;
        padding: 0 18px;
        border-radius: 15px;
    }

    .home-contact-form-textarea {
        min-height: 142px;
        padding: 18px;
        border-radius: 15px;
        resize: vertical;
    }

    .home-contact-form-input::placeholder,
    .home-contact-form-textarea::placeholder {
        color: #7b8495;
    }

    .home-contact-form-input:focus,
    .home-contact-form-textarea:focus {
        border-color: rgba(36, 87, 214, .72);
        background: #ffffff;
        box-shadow: 0 0 0 5px rgba(36, 87, 214, .10);
    }

    .home-contact-form-error {
        margin-top: 7px;
        color: #ef4444;
        font-size: 13px;
        font-weight: 750;
    }

    .home-contact-form-success {
        margin-bottom: 22px;
        padding: 14px 16px;
        border-radius: 15px;
        color: #15803d;
        background: rgba(34, 197, 94, .10);
        border: 1px solid rgba(34, 197, 94, .24);
        font-size: 14px;
        font-weight: 850;
    }

    .home-contact-submit-button {
        width: 100%;
        min-height: 58px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        border: 0;
        border-radius: 13px;
        color: #ffffff;
        background: #0f4cc4;
        box-shadow: 0 16px 32px rgba(15, 76, 196, .22);
        cursor: pointer;
        font-size: 16px;
        font-weight: 950;
        transition: .2s ease;
    }

    .home-contact-submit-button:hover {
        transform: translateY(-1px);
        background: #0d43ae;
        box-shadow: 0 20px 42px rgba(15, 76, 196, .28);
    }

    .home-contact-submit-button:disabled {
        cursor: not-allowed;
        opacity: .72;
        transform: none;
    }

    @media (max-width: 1120px) {
        .design-showcase-section,
        .home-contact-section {
            padding: 38px;
        }

        .design-showcase-grid,
        .home-contact-grid {
            grid-template-columns: 1fr;
        }

        .diagram-canvas img {
            max-height: 430px;
        }

        .flowchart-canvas img {
            max-height: 170px;
        }
    }

    @media (max-width: 700px) {
        .design-showcase-section,
        .home-contact-section {
            margin-top: 48px;
            padding: 24px;
            border-radius: 26px;
        }

        .design-showcase-header {
            text-align: left;
            margin-bottom: 24px;
        }

        .design-info-card {
            padding: 22px;
        }

        .design-info-card h3 {
            font-size: 30px;
        }

        .design-description {
            font-size: 16px;
        }

        .design-point {
            grid-template-columns: 42px 1fr;
            gap: 12px;
            padding: 14px;
        }

        .design-point-number {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            font-size: 15px;
        }

        .design-point p {
            font-size: 15px;
        }

        .diagram-card-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .diagram-preview {
            padding: 16px;
        }

        .diagram-canvas {
            overflow-x: auto;
            justify-content: start;
        }

        .diagram-canvas img {
            min-width: 680px;
            max-height: 320px;
        }

        .flowchart-canvas img {
            min-width: 760px;
            max-height: 130px;
        }

        .home-contact-copy h2 {
            font-size: 38px;
        }

        .home-contact-copy p {
            margin-top: 20px;
            font-size: 16px;
        }

        .home-contact-info-list {
            gap: 22px;
            margin-top: 34px;
        }

        .home-contact-info-item {
            grid-template-columns: 50px 1fr;
            gap: 14px;
        }

        .home-contact-info-icon {
            width: 50px;
            height: 50px;
        }

        .home-contact-info-item strong,
        .home-contact-info-item a {
            font-size: 16px;
        }

        .home-contact-form-card {
            padding: 22px;
            border-radius: 24px;
        }

        .home-contact-form-input {
            height: 54px;
            font-size: 16px;
        }

        .home-contact-form-textarea {
            font-size: 16px;
        }
    }
</style>

<div>
    <section class="hero" id="about">
        <div class="container">
            <div class="hero-grid">
                <div class="portrait-card">
                    <div class="portrait-frame">
                        @if ($profile?->avatar_image_url)
                            <img src="{{ $profile->avatar_image_url }}" alt="{{ $displayName }}">
                        @else
                            <div class="portrait-fallback">
                                AR
                            </div>
                        @endif
                    </div>

                    <div class="floating-note">
                        <div class="note-icon">🎓</div>

                        <div>
                            <strong>Informatics Student</strong>
                            <span>Passionate about Web Development & UI/UX</span>
                        </div>
                    </div>
                </div>

                <div class="hero-copy">
                    <div class="eyebrow">Web Developer</div>

                    <h1>
                        Hi, I’m <span>{{ $firstName }}</span>
                    </h1>

                    <p class="hero-lead">
                        I build modern web applications with
                        <strong>Laravel, Livewire, Blade, Filament, MariaDB,</strong>
                        and <strong>Docker.</strong>
                    </p>

                    <p class="hero-bio">
                        {{ $displayBio }}
                    </p>

                    <div class="socials">
                        <a class="social" href="{{ $profile?->github_url ?? '#' }}" target="_blank" title="GitHub">
                            GH
                        </a>

                        <a class="social" href="{{ $profile?->website_url ?? '#' }}" target="_blank" title="Instagram">
                            IG
                        </a>

                        <a class="social" href="mailto:{{ $displayEmail }}" title="Email">
                            ✉
                        </a>
                    </div>

                    <div class="hero-actions">
                        <a href="{{ route('projects.index') }}" class="btn btn-primary">
                            ↓ View My Projects
                        </a>

                        <a href="{{ route('home') }}#contact" class="btn btn-outline">
                            ✦ Contact Me
                        </a>
                    </div>
                </div>
            </div>

            <div class="skills-band" id="skills">
                <div class="skills-head">
                    <p>Skills & Tech Stack</p>
                    <h2>Technologies I Work With</h2>
                </div>

                <div class="skills-list">
                    @foreach ($displaySkills->take(6) as $skill)
                        @php
                            $skillName = data_get($skill, 'name', 'Skill');
                            $skillCategory = data_get($skill, 'category', 'Tech');
                            $skillLevel = (int) data_get($skill, 'level', 80);
                            $skillKey = strtolower(trim($skillName));
                        @endphp

                        <div class="skill-card">
                            <div class="skill-mark">
                                @switch($skillKey)
                                    @case('laravel')
                                        <svg viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <path fill="#FF2D20" d="M87.7 16 64 29.7 40.3 16 16 29.7v27.4l23.7 13.7V43.4L64 57.1V84.6L40.3 70.9 16 84.6 40.3 98.3 64 84.6l23.7 13.7L112 84.6V57.1L87.7 43.4v27.4L64 84.6V57.1l23.7-13.7L112 57.1V29.7L87.7 16z"/>
                                        </svg>
                                        @break

                                    @case('filament v3')
                                    @case('filament')
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                            <defs>
                                                <linearGradient id="filamentGradientHome" x1="0" x2="1" y1="0" y2="1">
                                                    <stop offset="0%" stop-color="#f59e0b"/>
                                                    <stop offset="100%" stop-color="#f97316"/>
                                                </linearGradient>
                                            </defs>
                                            <path fill="url(#filamentGradientHome)" d="M17 11h30c2.2 0 4 1.8 4 4v3H27v8h18v7H27v20H17V15c0-2.2 1.8-4 4-4Z"/>
                                        </svg>
                                        @break

                                    @case('livewire')
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                            <defs>
                                                <linearGradient id="livewireGradientHome" x1="0" x2="1" y1="0" y2="1">
                                                    <stop offset="0%" stop-color="#8b5cf6"/>
                                                    <stop offset="100%" stop-color="#ec4899"/>
                                                </linearGradient>
                                            </defs>
                                            <path fill="url(#livewireGradientHome)" d="M39.6 8 18 34.4h12.4L24.4 56 46 29.6H33.6L39.6 8Z"/>
                                        </svg>
                                        @break

                                    @case('blade')
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                            <defs>
                                                <linearGradient id="bladeGradientHome" x1="0" x2="1" y1="0" y2="1">
                                                    <stop offset="0%" stop-color="#ef4444"/>
                                                    <stop offset="100%" stop-color="#b91c1c"/>
                                                </linearGradient>
                                            </defs>
                                            <path fill="url(#bladeGradientHome)" d="M50.6 9.8 21.3 24.4l-7.9 20.7 16.3 9.1 8.2-20.8 12.7-23.6Z"/>
                                            <path fill="#fecaca" d="m26.1 28.7 7.4 4.1-4.6 12-7.4-4.1 4.6-12Z"/>
                                        </svg>
                                        @break

                                    @case('mariadb')
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                            <path fill="#1F4D8F" d="M10 41c7.4-5.9 16.1-8.8 26.2-8.8 5.3 0 10.7.8 16.2 2.5-3.9-5.7-9.6-9.6-17.2-11.8l2.7-4.4-4.3 2.9-4.2-6-2.2 7.2c-7.7 1.8-13.5 5.7-17.2 11.7Z"/>
                                            <path fill="#30A9DE" d="M12 42.5c8.2-3.2 16.4-4.8 24.6-4.8 5.8 0 11.6.8 17.4 2.3-6.4 4.5-13.5 6.8-21.3 6.8-7.7 0-14.6-1.4-20.7-4.3Z"/>
                                            <circle cx="44.5" cy="27.5" r="1.5" fill="#1F4D8F"/>
                                        </svg>
                                        @break

                                    @case('docker')
                                        <svg viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg">
                                            <path fill="#2396ED" d="M34 54h12v12H34zm14 0h12v12H48zm14 0h12v12H62zm14 0h12v12H76zM48 40h12v12H48zm14 0h12v12H62zm14 0h12v12H76zM62 26h12v12H62z"/>
                                            <path fill="#2396ED" d="M104.7 57.8c-2.2-1.4-7.1-1.9-10.5-.9-.4-4.2-3.4-8-6.2-10.1l-2.6-1.8-1.7 2.7c-2.2 3.5-2.9 9.2-.8 12.6-.9.5-2.7 1.1-5.1 1.1H16c-1 14.4 5.3 25 21.9 25 13 0 22.7-5.9 27.3-16.8 5.7.1 17.8.2 25.1-3.4 5.7-2.8 10.3-8.6 12.2-17.3l.5-2.4-2.3-1.3Z"/>
                                        </svg>
                                        @break

                                    @default
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="32" cy="32" r="22" fill="#2457d6" opacity=".15"/>
                                            <path d="M32 18 43 24v16L32 46 21 40V24l11-6Z" fill="#2457d6"/>
                                        </svg>
                                @endswitch
                            </div>

                            <strong>{{ $skillName }}</strong>
                            <small>{{ $skillCategory }} · {{ $skillLevel }}%</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section-tight">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="eyebrow">My Recent Work</div>

                    <h2 class="section-title">Projects & Showcase</h2>

                    <p class="section-description">
                        Daftar project yang pernah atau sedang dibuat. Konten project ini dinamis dan bisa diatur melalui Filament Admin Panel.
                    </p>
                </div>

                <a href="{{ route('projects.index') }}" class="btn btn-outline">
                    View All Projects →
                </a>
            </div>

            @if (($featuredProjects ?? collect())->isNotEmpty())
                <div class="grid grid-3">
                    @foreach ($featuredProjects as $project)
                        <article class="project-card">
                            <a href="{{ route('projects.show', $project) }}" class="project-thumb">
                                @if ($project->project_image_url)
                                    <img src="{{ $project->project_image_url }}" alt="{{ $project->title }}">
                                @else
                                    <div class="project-thumb-fallback">
                                        <strong>{{ $project->title }}</strong>

                                        <div class="mock-dashboard">
                                            <div class="mock-side"></div>

                                            <div class="mock-main">
                                                <div class="mock-line"></div>
                                                <div class="mock-line"></div>
                                                <div class="mock-line"></div>

                                                <div class="mock-cards">
                                                    <div class="mock-card"></div>
                                                    <div class="mock-card"></div>
                                                    <div class="mock-card"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </a>

                            <div class="project-body">
                                <div class="project-top">
                                    <span class="status status-{{ $project->status }}">
                                        {{ $project->status_label }}
                                    </span>

                                    <strong>{{ $project->progress }}%</strong>
                                </div>

                                <h3>{{ $project->title }}</h3>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($project->summary, 120) }}
                                </p>

                                <div class="tags">
                                    @foreach (($project->tech_stack ?? []) as $tech)
                                        <span class="tag">{{ $tech }}</span>
                                    @endforeach
                                </div>

                                <div class="project-footer">
                                    <div class="progress-mini">
                                        <div class="progress-fill" style="width: {{ $project->progress }}%"></div>
                                    </div>

                                    <a href="{{ route('projects.show', $project) }}" style="color: var(--primary); font-weight: 950;">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <strong>Belum ada featured project.</strong>
                    <br>
                    Tambahkan project dari Filament Admin Panel dan aktifkan opsi Featured.
                </div>
            @endif

            <div class="design-showcase-section">
                <div class="design-showcase-header">
                    <div class="eyebrow">Rencana Perancangan</div>

                    <h2>ERD & Flowchart Project Meal Plan</h2>

                    <p>
                        Diagram ini menjelaskan rancangan database dan alur sistem pada project Meal Plan.
                        ERD menampilkan relasi tabel utama, sedangkan flowchart menjelaskan proses user
                        dari membuka website sampai melihat jadwal meal plan.
                    </p>
                </div>

                <div class="design-showcase-grid">
                    <article class="design-card design-info-card">
                        <div class="eyebrow">
                            Rencana Perancangan
                        </div>

                        <h3>
                            ERD & Flowchart Project Meal Plan
                        </h3>

                        <p class="design-description">
                            Diagram ini menjelaskan rancangan database dan alur sistem pada project Meal Plan.
                            ERD menampilkan relasi tabel utama, sedangkan flowchart menjelaskan proses user
                            dari membuka website sampai melihat jadwal meal plan.
                        </p>

                        <div class="design-points">
                            <div class="design-point">
                                <div class="design-point-number">1</div>

                                <p>
                                    Users menyimpan akun pengguna sebagai pemilik data.
                                </p>
                            </div>

                            <div class="design-point">
                                <div class="design-point-number">2</div>

                                <p>
                                    Foods dan ingredients menyimpan daftar makanan serta bahan.
                                </p>
                            </div>

                            <div class="design-point">
                                <div class="design-point-number">3</div>

                                <p>
                                    Meal plans dan meal plan items menyimpan rencana makan harian.
                                </p>
                            </div>

                            <div class="design-point">
                                <div class="design-point-number">4</div>

                                <p>
                                    Flowchart menjelaskan alur register/login, pilih meal plan,
                                    input tanggal, pilih makanan, input porsi, simpan, dan lihat jadwal.
                                </p>
                            </div>
                        </div>
                    </article>

                    <div class="diagram-stack-vertical">
                        <article class="design-card">
                            <div class="diagram-card-head">
                                <div class="diagram-title-left">
                                    <div class="diagram-icon">
                                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none">
                                            <path d="M7 4h4v4H7V4ZM13 4h4v4h-4V4ZM7 16h4v4H7v-4ZM13 16h4v4h-4v-4ZM9 8v4h6V8M9 12v4M15 12v4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>

                                    <h3>Entity Relationship Diagram</h3>
                                </div>

                                <span class="diagram-pill">ERD</span>
                            </div>

                            <div class="diagram-preview">
                                <div class="diagram-canvas">
                                    @if ($erdUrl)
                                        <img src="{{ $erdUrl }}?v={{ time() }}" alt="ERD Project Meal Plan">
                                    @else
                                        <div class="diagram-empty-clean">
                                            ERD PNG belum ditemukan.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>

                        <article class="design-card">
                            <div class="diagram-card-head">
                                <div class="diagram-title-left">
                                    <div class="diagram-icon">
                                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none">
                                            <path d="M5 5h5v5H5V5ZM14 4h5v5h-5V4ZM14 15h5v5h-5v-5ZM10 7h4M16.5 9v6M10 17h4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>

                                    <h3>User Flowchart</h3>
                                </div>

                                <span class="diagram-pill">Flowchart</span>
                            </div>

                            <div class="diagram-preview">
                                <div class="diagram-canvas flowchart-canvas">
                                    @if ($flowchartUrl)
                                        <img src="{{ $flowchartUrl }}?v={{ time() }}" alt="Flowchart Sistem Meal Plan">
                                    @else
                                        <div class="diagram-empty-clean">
                                            Flowchart PNG belum ditemukan.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>

            <section id="contact" class="home-contact-section">
                <div class="home-contact-grid">
                    <div class="home-contact-copy">
                        <div class="home-contact-kicker">
                            Get In Touch
                        </div>

                        <h2>
                            Let's work together
                        </h2>

                        <p>
                            Interested in collaborating or have a project in mind? Feel free to
                            reach out. I'm always open to discussing new opportunities and
                            technical challenges.
                        </p>

                        <div class="home-contact-info-list">
                            <div class="home-contact-info-item">
                                <div class="home-contact-info-icon">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M4 6.5h16v11H4v-11Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="m4.5 7 7.5 6 7.5-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>

                                <div>
                                    <small>Email</small>
                                    <a href="mailto:{{ $displayEmail }}">
                                        {{ $displayEmail }}
                                    </a>
                                </div>
                            </div>

                            <div class="home-contact-info-item">
                                <div class="home-contact-info-icon">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M8.5 5.5 10 9l-2 1.5c1.2 2.5 3 4.3 5.5 5.5l1.5-2 3.5 1.5v3c0 .8-.7 1.5-1.5 1.5C9.5 20 4 14.5 4 7c0-.8.7-1.5 1.5-1.5h3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    </svg>
                                </div>

                                <div>
                                    <small>Phone</small>
                                    <a href="tel:{{ $displayPhone }}">
                                        {{ $displayPhone }}
                                    </a>
                                </div>
                            </div>

                            <div class="home-contact-info-item">
                                <div class="home-contact-info-icon">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M12 21s7-5.2 7-12a7 7 0 1 0-14 0c0 6.8 7 12 7 12Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M12 11.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                </div>

                                <div>
                                    <small>Location</small>
                                    <strong>
                                        {{ $displayLocation }}
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form wire:submit="submit" class="home-contact-form-card">
                        @if ($success ?? false)
                            <div class="home-contact-form-success">
                                Pesan berhasil dikirim. Terima kasih sudah menghubungi saya.
                            </div>
                        @endif

                        <div class="home-contact-form-group">
                            <label class="home-contact-form-label" for="home_contact_name">
                                Name
                            </label>

                            <input
                                id="home_contact_name"
                                type="text"
                                class="home-contact-form-input"
                                wire:model="name"
                                placeholder="John Doe"
                            >

                            @error('name')
                                <div class="home-contact-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="home-contact-form-group">
                            <label class="home-contact-form-label" for="home_contact_email">
                                Email
                            </label>

                            <input
                                id="home_contact_email"
                                type="email"
                                class="home-contact-form-input"
                                wire:model="email"
                                placeholder="john@example.com"
                            >

                            @error('email')
                                <div class="home-contact-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="home-contact-form-group">
                            <label class="home-contact-form-label" for="home_contact_subject">
                                Subject
                            </label>

                            <input
                                id="home_contact_subject"
                                type="text"
                                class="home-contact-form-input"
                                wire:model="subject"
                                placeholder="Project Inquiry"
                            >

                            @error('subject')
                                <div class="home-contact-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="home-contact-form-group">
                            <label class="home-contact-form-label" for="home_contact_message">
                                Message
                            </label>

                            <textarea
                                id="home_contact_message"
                                class="home-contact-form-textarea"
                                wire:model="message"
                                placeholder="Hello Adelia..."
                            ></textarea>

                            @error('message')
                                <div class="home-contact-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="home-contact-submit-button" wire:loading.attr="disabled">
                            <span wire:loading.remove>
                                Send Message
                            </span>

                            <span wire:loading>
                                Sending...
                            </span>

                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none">
                                <path d="M4 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </section>
</div>