<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/** A staff login: an admin, or a doctor tied to one therapist. */
class User extends Authenticatable
{
    public const UPDATED_AT = null;

    protected $rememberTokenName = '';

    protected $fillable = ['role', 'therapist_slug', 'name', 'email', 'password'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
