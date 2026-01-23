<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
       use HasFactory;

    protected $fillable = [
        'image',
        'book_name',
        'author',
        'quantity',
        'avaiable_quantity',
    ];
}
