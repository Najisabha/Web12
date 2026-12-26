<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public const ADMIN = 'admin';

    public const STUDENT = 'student';

    protected $attributes = ['role' => self::STUDENT, 'is_active' => true, 'session_version' => 0];

    protected $fillable = ['name', 'email', 'username', 'password'];

    protected $hidden = ['password', 'remember_token', 'admin_slot', 'session_version'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'session_version' => 'integer',
            'expires_at' => 'date',
        ];
    }

    public function dashboardRoute(): string
    {
        return $this->role === self::ADMIN ? 'admin.dashboard' : 'student.dashboard';
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(StudentPayment::class, 'student_id');
    }

    public function studentNotifications(): HasMany
    {
        return $this->hasMany(StudentNotification::class, 'student_id');
    }

    public function canAccessStudentArea(): bool
    {
        return $this->is_active && ($this->expires_at === null || $this->expires_at->toDateString() >= today()->toDateString());
    }
}
