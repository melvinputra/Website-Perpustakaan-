<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'publisher',
        'year',
        'stock',
        'available',
        'category',
        'description',
        'cover_image',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
