<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'admin']);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'super_admin' => 'Super Admin',
            'admin' => 'Admin',
            'product_manager' => 'Product Manager',
            'order_manager' => 'Order Manager',
            'content_manager' => 'Content Manager',
            'marketing_manager' => 'Marketing Manager',
            'support_agent' => 'Support Agent',
            default => ucfirst(str_replace('_', ' ', $this->role)),
        };
    }

    public function hasRole(string|array $roles): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (is_string($roles)) {
            $roles = explode(',', $roles);
        }
        
        $roles = array_map('trim', $roles);
        
        // Admin has almost full access. 
        // We will just let 'admin' role bypass most checks unless explicitly forbidden.
        // Actually, explicit is better. 'admin' will be added to the allowed roles in web.php.

        return in_array($this->role, $roles);
    }
}
