<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $appends = [
        'thumbnail_url',
    ];

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'description',
        'thumbnail',
        'preview_video',
        'price',
        'discounted_price',
        'level',
        'status',
        'instructor_id',
        'category_id',
        'rating',
        'review_count',
    ];

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('sort_order');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function getApprovedReviewsAttribute()
    {
        return $this->reviews()->approved()->with('user')->get();
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->approved()->avg('rating') ?? 0;
    }

    public function getReviewCountAttribute()
    {
        return $this->reviews()->approved()->count();
    }

    public function getThumbnailUrlAttribute()
    {
        if (!$this->thumbnail) {
            return null;
        }

        return asset('storage/' . ltrim($this->thumbnail, '/'));
    }
}
