<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'slug', 
        'category', 
        'description', // Baru
        'features', // Baru
        'tech_stack', // Baru
        'total_investment', // Baru
        'timeline', // Baru
        'complexity', // Baru
        'demo_url', 
        'image_path', 
        'status'
    ];

    // WAJIB: Casting kolom JSON agar otomatis dikonversi jadi array di PHP/Next.js
    protected $casts = [
        'features' => 'array',
        'tech_stack' => 'array',
    ];
}