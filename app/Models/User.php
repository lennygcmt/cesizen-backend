<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'utilisateurs';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'role',
        'actif',
        'token_reset',
        'token_expiration',
    ];

    protected $hidden = ['password', 'remember_token', 'token_reset'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'token_expiration' => 'datetime',
            'actif' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function pages()
    {
        return $this->hasMany(PageInformation::class, 'id_auteur');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}