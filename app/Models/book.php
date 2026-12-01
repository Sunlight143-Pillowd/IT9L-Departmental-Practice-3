<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class book extends Model
{
    protected $fillable = [
        'bookTitle',
        'author',
        'category',
        'unitPrice',
        'description',
        'availabilityStatus',
    ];
}
