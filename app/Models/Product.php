<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi mass-assignment
    protected $fillable = [
    'category_id',
    'name',
    'code',
    'is_active',
    'user_created_id',
    'user_updated_id', 
    'img_url',
];

    // Relasi: Produk milik satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // (Opsional) Relasi: Produk dibuat oleh user tertentu
    public function creator()
    {
        return $this->belongsTo(User::class, 'user_created_id');
    }
}
