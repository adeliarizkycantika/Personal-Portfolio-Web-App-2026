<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'description',

        'diagram_type',
        'diagram_image',
        'diagram_description',

        'diagram_title',
        'diagram_png',
        'diagram_notes',

        'tech_stack',
        'status',
        'progress',
        'featured',
        'sort_order',
        'image_url',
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

    public function getDiagramPngUrlAttribute(): ?string
    {
        if (blank($this->diagram_png)) {
            return null;
        }

        if (Str::startsWith($this->diagram_png, ['http://', 'https://'])) {
            return $this->diagram_png;
        }

        return Storage::disk('public')->url($this->diagram_png);
    }
}