<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'headline',
        'bio',
        'email',
        'phone',
        'location',
        'avatar_url',
        'avatar_image',
        'github_url',
        'linkedin_url',
        'website_url',
    ];

    public function getAvatarImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl(
            uploadedPath: $this->avatar_image,
            fallbackPath: $this->avatar_url,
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