<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     * Ini penting untuk keamanan saat menggunakan metode create() atau update().
     */
    protected $fillable = [
        'title',
        'description',
        'ingredients',
        'instructions',
        'image',
        'is_favorite',
    ];
}
