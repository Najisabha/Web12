<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ADMIN = 'admin';

    public const STUDENT = 'student';

    protected $attributes = ['role' => self::STUDENT];

    protected $fillable = ['name', 'email', 'username', 'password'];

    protected $hidden = ['password', 'remember_token', 'admin_slot'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function dashboardRoute(): string
    {
        return $this->role === self::ADMIN ? 'admin.dashboard' : 'student.dashboard';
    }
}
