<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Tambahkan kode ini agar kolom bisa diisi lewat formulir
    protected $fillable = [
        'name',
        'description',
        'price',
    ];
}