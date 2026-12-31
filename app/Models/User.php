<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the associated orang tua profile.
     */
    public function orangTua(): HasOne
    {
        return $this->hasOne(OrangTua::class);
    }

    /**
     * Check if user is superadmin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /**
     * Check if user is guru (teacher).
     */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Check if user is admin (backward compatibility for guru).
     */
    public function isAdmin(): bool
    {
        return $this->role === 'guru' || $this->role === 'superadmin';
    }

    /**
     * Check if user is parent (orang tua).
     */
    public function isParent(): bool
    {
        return $this->role === 'parent';
    }

    /**
     * Extract clean 2-letter avatar initials, skipping Indonesian/Islamic titles.
     */
    public function initials(): string
    {
        $clean = trim((string) $this->name);
        $titlePattern = '/^(ustadzah|ustadz|ust\.?|hj\.?|h\.?|kh\.?|prof\.?|drs\.?|dr\.?|ir\.?)\s+/i';

        while (preg_match($titlePattern, $clean)) {
            $clean = trim((string) preg_replace($titlePattern, '', $clean, 1));
        }

        if ($clean === '') {
            $clean = trim((string) $this->name);
        }

        $words = preg_split('/\s+/', $clean, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($words) >= 2) {
            return mb_strtoupper(mb_substr($words[0], 0, 1).mb_substr($words[1], 0, 1));
        }

        return mb_strtoupper(mb_substr($clean, 0, 2));
    }

    /**
     * Format greeting for Guru without duplicating Ustadz/Ustadzah titles.
     */
    public function guruGreeting(): string
    {
        $name = trim((string) $this->name);

        if (preg_match('/^(ustadzah|ustadz|ust\.?)\b/i', $name)) {
            return 'Assalamualaikum, '.$name;
        }

        return 'Assalamualaikum, Ustadz/ah '.$name;
    }
}
