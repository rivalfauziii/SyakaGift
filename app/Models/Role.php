<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // Menonaktifkan timestamps karena di tabel roles kita tidak memakai created_at & updated_at
    public $timestamps = false; 

    protected $fillable = [
        'nama_role',
        'slug',
    ];

    // Relasi: Satu Role memiliki banyak User (1-to-Many)
    public function users()
    {
        return $this->hasMany(User::class, 'id_role');
    }
}