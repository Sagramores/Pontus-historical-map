<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'privacy_accepted_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function records(): HasMany { return $this->hasMany(Record::class, 'researcher_id'); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isCurator(): bool { return in_array($this->role, ['admin', 'curator'], true); }
    public function canContribute(): bool { return in_array($this->role, ['admin', 'curator', 'researcher'], true); }
}
