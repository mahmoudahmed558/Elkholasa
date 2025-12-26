<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_premium',
        'premium_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'premium_expires_at' => 'datetime',
            'is_premium' => 'boolean',
        ];
    }

    /**
     * Check if the user has an active premium subscription.
     */
    public function isPremium(): bool
    {
        // User is premium IF:
        // 1. is_premium flag is true
        // 2. AND premium_expires_at is either NULL (lifetime) OR in the future
        if (!$this->is_premium) {
            return false;
        }

        if ($this->premium_expires_at === null) {
            return true; // Lifetime or manual override without expiry
        }

        return $this->premium_expires_at->isFuture();
    }

    public function documents(){
        return $this->hasMany(Document::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
