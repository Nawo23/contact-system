<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    // Add this array
    protected $fillable = [
        'name',
        'email',
        'phone',
        'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}