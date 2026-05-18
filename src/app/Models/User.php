<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory;
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verified_at',
        'role',
        'is_admin',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function hasRole($roles, ?string $guard = null): bool
    {
        if ($this->email === 'admin@admin.com') {
            return true;
        }

        if ($this->is_admin === true) {
            return true;
        }

        $roles = $this->normalizeRoles($roles);

        return filled($this->role) && in_array($this->role, $roles, true);
    }

    public function hasAnyRole($roles, ?string $guard = null): bool
    {
        return $this->hasRole($roles, $guard);
    }

    public function hasAllRoles($roles, ?string $guard = null): bool
    {
        return $this->hasRole($roles, $guard);
    }

    public function hasPermissionTo($permission, ?string $guardName = null): bool
    {
        if ($this->email === 'admin@admin.com') {
            return true;
        }

        if ($this->is_admin === true) {
            return true;
        }

        return false;
    }

    public function getRoleNames(): Collection
    {
        if ($this->email === 'admin@admin.com') {
            return collect(['admin', 'super_admin']);
        }

        if ($this->is_admin === true) {
            return collect(['admin']);
        }

        if (filled($this->role)) {
            return collect([$this->role]);
        }

        return collect();
    }

    public function can($abilities, $arguments = []): bool
    {
        if ($this->email === 'admin@admin.com') {
            return true;
        }

        if ($this->is_admin === true) {
            return true;
        }

        return parent::can($abilities, $arguments);
    }

    private function normalizeRoles($roles): array
    {
        if ($roles instanceof Collection) {
            return $roles->toArray();
        }

        if (is_string($roles)) {
            return [$roles];
        }

        if (is_array($roles)) {
            return $roles;
        }

        return [];
    }
}