<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/** حساب إدارة (guard: admin) */
class Admin extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
