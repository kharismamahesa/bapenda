<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'id_uptup',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'id_uptup' => 'integer',
    ];

    /**
     * Check if user is superadmin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /**
     * Check if user may access SAMSAT website management menus (Berita Samsat, etc.).
     */
    public function hasSamsatWebsiteAccess(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($this->role !== 'uptup' || ! $this->id_uptup) {
            return false;
        }

        $allowedOffices = AppSetting::getIntArray(
            'SAMSAT_WEBSITE',
            config('services.samsat.website_offices', [])
        );

        return in_array((int) $this->id_uptup, $allowedOffices, true);
    }
}
