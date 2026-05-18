<div>
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="eyebrow">Project Showcase</div>
                    <h1 class="section-title">Projects & Portfolio</h1>
                    <p class="section-description">
                        Kumpulan project yang pernah atau sedang dibuat. Progress dan status project dapat diperbarui secara dinamis dari admin panel.
                    </p>
                </div>

                <a href="{{ route('contact') }}" class="btn btn-primary">
                    Discuss Project
                </a>
            </div>

            <div class="filter">
                <button wire:click="$set('status', 'all')" class="{{ $status === 'all' ? 'active' : '' }}">
                    Semua
                </button>

                <button wire:click="$set('status', 'planned')" class="{{ $status === 'planned' ? 'active' : '' }}">
                    Planned
                </button>

                <button wire:click="$set('status', 'in_progress')" class="{{ $status === 'in_progress' ? 'active' : '' }}">
                    In Progress
                </button>

                <button wire:click="$set('status', 'completed')" class="{{ $status === 'completed' ? 'active' : '' }}">
                    Completed
                </button>
            </div>

            @if ($projects->isNotEmpty())
                <div class="grid grid-4">
                    @foreach ($projects as $project)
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
                                    {{ \Illuminate\Support\Str::limit($project->summary, 115) }}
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
                    <strong>Project belum tersedia.</strong>
                    <br>
                    Silakan tambahkan data project melalui Filament Admin Panel.
                </div>
            @endif
        </div>
    </section>
</div>