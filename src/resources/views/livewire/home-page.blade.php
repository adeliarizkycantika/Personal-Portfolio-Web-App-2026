@php
    $displayName = $profile?->name ?? 'Adelia Rizky Cantika';
    $firstName = explode(' ', trim($displayName))[0] ?? $displayName;
    $displayBio = $profile?->bio ?? 'Saya adalah Fullstack Developer';
    $displayEmail = $profile?->email ?? 'adeliarizkycantikaa@gmail.com';

    $fallbackSkills = collect([
        ['name' => 'Laravel', 'category' => 'Backend', 'level' => 90],
        ['name' => 'Filament V3', 'category' => 'Admin Panel', 'level' => 85],
        ['name' => 'Livewire', 'category' => 'Frontend', 'level' => 82],
        ['name' => 'Blade', 'category' => 'Frontend', 'level' => 88],
        ['name' => 'MariaDB', 'category' => 'Database', 'level' => 80],
        ['name' => 'Docker', 'category' => 'DevOps', 'level' => 75],
    ]);

    $displaySkills = ($skills ?? collect())->isNotEmpty() ? $skills : $fallbackSkills;

    $erdFilePath = public_path('images/diagrams/portfolio-erd.png');
    $flowchartFilePath = public_path('images/diagrams/meal-plan-flowchart.png');

    $erdUrl = file_exists($erdFilePath)
        ? asset('images/diagrams/portfolio-erd.png')
        : null;

    $flowchartUrl = file_exists($flowchartFilePath)
        ? asset('images/diagrams/meal-plan-flowchart.png')
        : null;
@endphp

<style>
    .planning-section {
        margin-top: 58px;
    }

    .planning-card {
        padding: 26px;
        border-radius: 30px;
        background:
            radial-gradient(circle at 90% 10%, rgba(36, 87, 214, .10), transparent 24%),
            linear-gradient(135deg, #f8fbff, #ffffff);
        border: 1px solid rgba(227, 234, 245, .98);
        box-shadow: 0 18px 42px rgba(16, 24, 40, .08);
    }

    .planning-grid {
        display: grid;
        grid-template-columns: .76fr 1.24fr;
        gap: 24px;
        align-items: start;
    }

    .planning-info {
        padding: 24px;
        border-radius: 24px;
        background: #ffffff;
        border: 1px solid rgba(227, 234, 245, .98);
        box-shadow: 0 10px 24px rgba(16, 24, 40, .05);
    }

    .planning-info h3 {
        margin: 12px 0 10px;
        font-size: 30px;
        line-height: 1.1;
        letter-spacing: -1px;
    }

    .planning-info p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .planning-points {
        display: grid;
        gap: 10px;
        margin-top: 20px;
    }

    .planning-point {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 13px;
        border-radius: 15px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        font-size: 13px;
        font-weight: 850;
        color: #334155;
    }

    .planning-point span {
        width: 28px;
        height: 28px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        color: #fff;
        background: linear-gradient(135deg, var(--primary), #1d4ed8);
        font-size: 12px;
        flex: 0 0 auto;
    }

    .diagram-stack {
        display: grid;
        gap: 18px;
    }

    .diagram-box {
        padding: 16px;
        border-radius: 24px;
        background: #ffffff;
        border: 1px solid rgba(227, 234, 245, .98);
        box-shadow: 0 10px 24px rgba(16, 24, 40, .05);
        overflow: hidden;
    }

    .diagram-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .diagram-title h4 {
        margin: 0;
        font-size: 17px;
        line-height: 1.25;
    }

    .diagram-badge {
        padding: 7px 10px;
        border-radius: 99px;
        color: var(--primary);
        background: var(--primary-soft);
        font-size: 11px;
        font-weight: 950;
        white-space: nowrap;
    }

    .diagram-frame {
        width: 100%;
        padding: 14px;
        border-radius: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        overflow-x: auto;
    }

    .diagram-frame img {
        width: 100%;
        height: auto;
        max-height: 640px;
        object-fit: contain;
        display: block;
        border-radius: 14px;
        background: #ffffff;
    }

    .diagram-frame-flowchart img {
        min-width: 760px;
        max-height: 220px;
    }

    .diagram-empty {
        width: 100%;
        min-height: 260px;
        padding: 28px;
        border-radius: 18px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        color: #64748b;
        display: grid;
        place-items: center;
        text-align: center;
        font-weight: 800;
    }

    .diagram-empty code {
        display: inline-block;
        margin-top: 8px;
        padding: 6px 9px;
        border-radius: 8px;
        background: #eaf1ff;
        color: #2457d6;
        font-size: 12px;
    }

    @media (max-width: 1020px) {
        .planning-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div>
    <section class="hero" id="about">
        <div class="container">
            <div class="hero-grid">
                <div class="portrait-card">
                    <div class="portrait-frame">
                        @if ($profile?->avatar_url)
                            <img src="{{ $profile->avatar_url }}" alt="{{ $displayName }}">
                        @else
                            <div class="portrait-illustration" aria-label="{{ $displayName }}">
                                <div class="person">
                                    <div class="person-hijab"></div>
                                    <div class="person-face">
                                        <div class="person-smile"></div>
                                    </div>
                                    <div class="person-body"></div>
                                </div>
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

                        <a href="{{ route('contact') }}" class="btn btn-outline">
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
                                        <svg viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Laravel logo" role="img">
                                            <path fill="#FF2D20" d="M87.7 16 64 29.7 40.3 16 16 29.7v27.4l23.7 13.7V43.4L64 57.1V84.6L40.3 70.9 16 84.6 40.3 98.3 64 84.6l23.7 13.7L112 84.6V57.1L87.7 43.4v27.4L64 84.6V57.1l23.7-13.7L112 57.1V29.7L87.7 16z"/>
                                        </svg>
                                        @break

                                    @case('filament v3')
                                    @case('filament')
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-label="Filament logo" role="img">
                                            <defs>
                                                <linearGradient id="filamentGradient" x1="0" x2="1" y1="0" y2="1">
                                                    <stop offset="0%" stop-color="#f59e0b"/>
                                                    <stop offset="100%" stop-color="#f97316"/>
                                                </linearGradient>
                                            </defs>
                                            <path fill="url(#filamentGradient)" d="M17 11h30c2.2 0 4 1.8 4 4v3H27v8h18v7H27v20H17V15c0-2.2 1.8-4 4-4Z"/>
                                        </svg>
                                        @break

                                    @case('livewire')
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-label="Livewire logo" role="img">
                                            <defs>
                                                <linearGradient id="livewireGradient" x1="0" x2="1" y1="0" y2="1">
                                                    <stop offset="0%" stop-color="#8b5cf6"/>
                                                    <stop offset="100%" stop-color="#ec4899"/>
                                                </linearGradient>
                                            </defs>
                                            <path fill="url(#livewireGradient)" d="M39.6 8 18 34.4h12.4L24.4 56 46 29.6H33.6L39.6 8Z"/>
                                        </svg>
                                        @break

                                    @case('blade')
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-label="Blade logo" role="img">
                                            <defs>
                                                <linearGradient id="bladeGradient" x1="0" x2="1" y1="0" y2="1">
                                                    <stop offset="0%" stop-color="#ef4444"/>
                                                    <stop offset="100%" stop-color="#b91c1c"/>
                                                </linearGradient>
                                            </defs>
                                            <path fill="url(#bladeGradient)" d="M50.6 9.8 21.3 24.4l-7.9 20.7 16.3 9.1 8.2-20.8 12.7-23.6Z"/>
                                            <path fill="#fecaca" d="m26.1 28.7 7.4 4.1-4.6 12-7.4-4.1 4.6-12Z"/>
                                        </svg>
                                        @break

                                    @case('mariadb')
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-label="MariaDB logo" role="img">
                                            <path fill="#1F4D8F" d="M10 41c7.4-5.9 16.1-8.8 26.2-8.8 5.3 0 10.7.8 16.2 2.5-3.9-5.7-9.6-9.6-17.2-11.8l2.7-4.4-4.3 2.9-4.2-6-2.2 7.2c-7.7 1.8-13.5 5.7-17.2 11.7Z"/>
                                            <path fill="#30A9DE" d="M12 42.5c8.2-3.2 16.4-4.8 24.6-4.8 5.8 0 11.6.8 17.4 2.3-6.4 4.5-13.5 6.8-21.3 6.8-7.7 0-14.6-1.4-20.7-4.3Z"/>
                                            <circle cx="44.5" cy="27.5" r="1.5" fill="#1F4D8F"/>
                                        </svg>
                                        @break

                                    @case('docker')
                                        <svg viewBox="0 0 128 128" xmlns="http://www.w3.org/2000/svg" aria-label="Docker logo" role="img">
                                            <path fill="#2396ED" d="M34 54h12v12H34zm14 0h12v12H48zm14 0h12v12H62zm14 0h12v12H76zM48 40h12v12H48zm14 0h12v12H62zm14 0h12v12H76zM62 26h12v12H62z"/>
                                            <path fill="#2396ED" d="M104.7 57.8c-2.2-1.4-7.1-1.9-10.5-.9-.4-4.2-3.4-8-6.2-10.1l-2.6-1.8-1.7 2.7c-2.2 3.5-2.9 9.2-.8 12.6-.9.5-2.7 1.1-5.1 1.1H16c-1 14.4 5.3 25 21.9 25 13 0 22.7-5.9 27.3-16.8 5.7.1 17.8.2 25.1-3.4 5.7-2.8 10.3-8.6 12.2-17.3l.5-2.4-2.3-1.3Z"/>
                                        </svg>
                                        @break

                                    @default
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-label="Default skill icon" role="img">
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
                                @if ($project->image_url)
                                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}">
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

            <div class="planning-section">
                <div class="planning-card">
                    <div class="planning-grid">
                        <div class="planning-info">
                            <div class="eyebrow">Rencana Perancangan</div>

                            <h3>ERD & Flowchart Project Meal Plan</h3>

                            <p>
                                Diagram ini menjelaskan rancangan database dan alur sistem pada project Meal Plan.
                                ERD menampilkan relasi tabel utama, sedangkan flowchart menjelaskan proses user
                                dari membuka website sampai melihat jadwal meal plan.
                            </p>

                            <div class="planning-points">
                                <div class="planning-point">
                                    <span>1</span>
                                    Users menyimpan akun pengguna sebagai pemilik data.
                                </div>

                                <div class="planning-point">
                                    <span>2</span>
                                    Foods dan ingredients menyimpan daftar makanan serta bahan.
                                </div>

                                <div class="planning-point">
                                    <span>3</span>
                                    Meal plans dan meal plan items menyimpan rencana makan harian.
                                </div>

                                <div class="planning-point">
                                    <span>4</span>
                                    Flowchart menjelaskan alur register/login, pilih meal plan, input tanggal, pilih makanan, input porsi, simpan, dan lihat jadwal.
                                </div>
                            </div>
                        </div>

                        <div class="diagram-stack">
                            <div class="diagram-box">
                                <div class="diagram-title">
                                    <h4>ERD Project Meal Plan</h4>
                                    <span class="diagram-badge">ERD</span>
                                </div>

                                <div class="diagram-frame">
                                    @if ($erdUrl)
                                        <img
                                            src="{{ $erdUrl }}?v={{ time() }}"
                                            alt="ERD Project Meal Plan"
                                        >
                                    @else
                                        <div class="diagram-empty">
                                            <div>
                                                ERD PNG belum ditemukan.
                                                <br>
                                                Simpan file ke:
                                                <br>
                                                <code>src/public/images/diagrams/portfolio-erd.png</code>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="diagram-box">
                                <div class="diagram-title">
                                    <h4>Flowchart Sistem Meal Plan</h4>
                                    <span class="diagram-badge">Flowchart</span>
                                </div>

                                <div class="diagram-frame diagram-frame-flowchart">
                                    @if ($flowchartUrl)
                                        <img
                                            src="{{ $flowchartUrl }}?v={{ time() }}"
                                            alt="Flowchart Sistem Meal Plan"
                                        >
                                    @else
                                        <div class="diagram-empty">
                                            <div>
                                                Flowchart PNG belum ditemukan.
                                                <br>
                                                Simpan file ke:
                                                <br>
                                                <code>src/public/images/diagrams/meal-plan-flowchart.png</code>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>