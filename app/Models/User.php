<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Wajib di production (APP_ENV=production): tanpa ini panel /admin menolak login.
     * Batasi ke domain email tim admin Anda (ganti sesuai kebutuhan).
     */
    public function canAccessPanel(Panel $panel): bool
    {
        $allowedDomains = array_filter(explode(',', (string) config('wedding.admin_email_domains')));

        if (empty($allowedDomains)) {
            return true; // belum dibatasi — atur WEDDING_ADMIN_EMAIL_DOMAINS di .env
        }

        foreach ($allowedDomains as $domain) {
            if (str_ends_with($this->email, '@' . trim($domain))) {
                return true;
            }
        }

        return false;
    }
}
