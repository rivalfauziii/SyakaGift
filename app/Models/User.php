<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Pesanan;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'id_role',
        'nama',
        'email',
        'password',
        'no_telepon',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi: Setiap User memiliki satu Role (Belongs-To)
    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }

    // Relasi: Satu User bisa punya banyak Alamat
    public function alamats()
    {
        return $this->hasMany(Alamat::class, 'id_user');
    }

    public function pesenans()
    {
        // Sesuaikan 'id_user' dengan foreign key yang ada di tabel 'pesenans' Anda
        return $this->hasMany(Pesanan::class, 'id_user');
    }
}