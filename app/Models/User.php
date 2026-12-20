<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'username', 'no_hp', 'avatar','banner', 'google_id', 'otp_code', 'otp_expires_at', 'otp_attempts', 'reset_code', 'reset_expires_at', 'reset_attempts'])]
#[Hidden(['password', 'remember_token', 'otp_code', 'reset_code'])]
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
            'otp_expires_at' => 'datetime',
            'password' => 'hashed',
            'reset_expires_at' => 'datetime',
        ];
    }

        public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
        public function searchHistories()
    {
        return $this->hasMany(SearchHistory::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
