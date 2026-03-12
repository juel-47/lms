<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'phone',
        'country',
        'avatar',
        'website',
        'social_links',
        'total_students',
        'total_courses',
        'total_reviews',
        'average_rating',
    ];

    protected $casts = [
        'social_links' => 'json',
        'average_rating' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
