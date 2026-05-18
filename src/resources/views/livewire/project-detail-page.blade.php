<div>
    <section class="section">
        <div class="container">
            <div style="margin-bottom: 22px;">
                <a href="{{ route('projects.index') }}" class="btn btn-outline">
                    ← Back to Projects
                </a>
            </div>

            <div class="detail-shell">
                <article class="card detail-card">
                    <div class="eyebrow">Project Detail</div>

                    <h1>{{ $project->title }}</h1>

                    <p class="section-description">
                        {{ $project->summary }}
                    </p>

                    <div class="project-thumb" style="height: 330px; border-radius: 22px; margin: 28px 0;">
                        @if ($project->image_url)
                            <img src="{{ $project->image_url }}" alt="{{ $project->title }}">
                        @else
                            <div class="project-thumb-fallback">
                                <strong style="font-size: 24px;">{{ $project->title }}</strong>

                                <div class="mock-dashboard" style="min-height: 210px;">
                                    <div class="mock-side"></div>
                                    <div class="mock-main">
                                        <div class="mock-line"></div>
                                        <div class="mock-line"></div>
                                        <div class="mock-line"></div>
                                        <div class="mock-cards">
                                            <div class="mock-card" style="height: 70px;"></div>
                                            <div class="mock-card" style="height: 70px;"></div>
                                            <div class="mock-card" style="height: 70px;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <h2 style="margin: 0 0 12px;">Overview</h2>

                    <p style="color: var(--muted); margin-top: 0;">
                        {!! nl2br(e($project->description ?? 'Belum ada deskripsi project.')) !!}
                    </p>

                    <h2 style="margin: 28px 0 12px;">Tech Stack</h2>

                    <div class="tags">
                        @forelse (($project->tech_stack ?? []) as $tech)
                            <span class="tag">{{ $tech }}</span>
                        @empty
                            <span class="tag">Laravel</span>
                            <span class="tag">Livewire</span>
                            <span class="tag">Blade</span>
                            <span class="tag">MariaDB</span>
                        @endforelse
                    </div>

                    <div style="margin-top: 34px;">
                        <div class="eyebrow">
                            Rencana Perancangan
                        </div>

                        <h2 style="margin: 12px 0 10px;">
                            {{ $project->diagram_title ?: 'ERD / Flowchart Sistem' }}
                        </h2>

                        <p style="color: var(--muted); margin-top: 0;">
                            Bagian ini menampilkan rancangan awal sistem berupa gambar diagram PNG
                            agar struktur dan alur project dapat dipahami secara visual.
                        </p>

                        @if ($project->diagram_png_url)
                            <div style="
                                margin-top: 20px;
                                padding: 16px;
                                border-radius: 24px;
                                background: #ffffff;
                                border: 1px solid rgba(227, 234, 245, .98);
                                box-shadow: 0 12px 30px rgba(16, 24, 40, .07);
                            ">
                                <a href="{{ $project->diagram_png_url }}" target="_blank" title="Buka diagram">
                                    <img
                                        src="{{ $project->diagram_png_url }}"
                                        alt="{{ $project->diagram_title ?: 'Diagram Project' }}"
                                        style="
                                            width: 100%;
                                            max-height: 720px;
                                            object-fit: contain;
                                            display: block;
                                            border-radius: 18px;
                                            background: #f8fafc;
                                        "
                                    >
                                </a>
                            </div>
                        @else
                            <div style="
                                margin-top: 20px;
                                padding: 28px;
                                border-radius: 22px;
                                background: #f8fafc;
                                border: 1px dashed #cbd5e1;
                                color: var(--muted);
                                text-align: center;
                            ">
                                <strong>Diagram PNG belum tersedia.</strong>
                                <br>
                                Upload gambar diagram dari Filament Admin Panel pada menu Projects.
                            </div>
                        @endif

                        @if ($project->diagram_notes)
                            <div style="
                                margin-top: 18px;
                                padding: 20px;
                                border-radius: 20px;
                                background: #f8fafc;
                                border: 1px solid rgba(227, 234, 245, .98);
                            ">
                                <strong style="display: block; margin-bottom: 8px;">
                                    Keterangan Diagram
                                </strong>

                                <p style="color: var(--muted); margin: 0;">
                                    {!! nl2br(e($project->diagram_notes)) !!}
                                </p>
                            </div>
                        @endif
                    </div>
                </article>

                <aside class="detail-meta">
                    <div class="meta-box">
                        <strong>Status</strong>
                        <span class="status status-{{ $project->status }}">
                            {{ $project->status_label }}
                        </span>
                    </div>

                    <div class="meta-box">
                        <strong>Progress</strong>

                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="progress-mini">
                                <div class="progress-fill" style="width: {{ $project->progress }}%"></div>
                            </div>

                            <b>{{ $project->progress }}%</b>
                        </div>
                    </div>

                    <div class="meta-box">
                        <strong>Diagram PNG</strong>

                        @if ($project->diagram_png_url)
                            <span style="color: #15803d; font-weight: 800;">
                                Sudah tersedia
                            </span>
                        @else
                            <span style="color: var(--muted);">
                                Belum tersedia
                            </span>
                        @endif
                    </div>

                    <div class="meta-box">
                        <strong>Tanggal Mulai</strong>
                        <span style="color: var(--muted);">
                            {{ $project->started_at ? $project->started_at->format('d M Y') : '-' }}
                        </span>
                    </div>

                    <div class="meta-box">
                        <strong>Tanggal Selesai</strong>
                        <span style="color: var(--muted);">
                            {{ $project->finished_at ? $project->finished_at->format('d M Y') : '-' }}
                        </span>
                    </div>

                    <div class="meta-box">
                        <strong>Project Links</strong>

                        <div style="display: grid; gap: 10px; margin-top: 12px;">
                            @if ($project->demo_url)
                                <a href="{{ $project->demo_url }}" target="_blank" class="btn btn-primary">
                                    Open Demo
                                </a>
                            @endif

                            @if ($project->repository_url)
                                <a href="{{ $project->repository_url }}" target="_blank" class="btn btn-outline">
                                    View Repository
                                </a>
                            @endif

                            @if (! $project->demo_url && ! $project->repository_url)
                                <span style="color: var(--muted);">
                                    Link project belum tersedia.
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="meta-box">
                        <strong>Need Similar Website?</strong>

                        <p style="color: var(--muted); margin-top: 6px;">
                            Hubungi saya untuk diskusi project atau kolaborasi.
                        </p>

                        <a href="{{ route('contact') }}" class="btn btn-primary" style="width: 100%;">
                            Contact Me
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</div>