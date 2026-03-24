<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    // Add this array inside the class
    protected $fillable = [
        'user_id',
        'device_token',
        'is_approved'
    ];
    
    // Optional: Define relationship to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}