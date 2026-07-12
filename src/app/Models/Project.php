<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'description',

        'image_url',
        'project_image',

        'diagram_type',
        'diagram_image',
        'diagram_description',

        'diagram_title',
        'erd_image',
        'flowchart_image',
        'diagram_png',
        'diagram_notes',

        'tech_stack',
        'status',
        'progress',
        'featured',
        'sort_order',
        'demo_url',
        'repository_url',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'featured' => 'boolean',
        'started_at' => 'date',
        'finished_at' => 'date',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'planned' => 'Planned',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            default => 'Unknown',
        };
    }

    public function getDiagramTypeLabelAttribute(): string
    {
        return match ($this->diagram_type) {
            'erd' => 'Entity Relationship Diagram (ERD)',
            'flowchart' => 'Flowchart Sistem',
            default => 'Diagram Perancangan',
        };
    }

    public function getProjectImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl(
            uploadedPath: $this->project_image,
            fallbackPath: $this->image_url,
        );
    }

    public function getErdImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl(
            uploadedPath: $this->erd_image,
            fallbackPath: $this->diagram_png ?? $this->diagram_image,
        );
    }

    public function getFlowchartImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl(
            uploadedPath: $this->flowchart_image,
        );
    }

    public function getDiagramPngUrlAttribute(): ?string
    {
        return $this->resolveImageUrl(
            uploadedPath: $this->diagram_png,
            fallbackPath: $this->diagram_image,
        );
    }

    private function resolveImageUrl(?string $uploadedPath = null, ?string $fallbackPath = null): ?string
    {
        $path = $uploadedPath ?: $fallbackPath;

        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}