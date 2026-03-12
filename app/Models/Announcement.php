<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'content',
        'type',
        'course_id',
        'user_id',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where('published_at', '<=', now());
    }

    public function scopeForUser($query, $userId)
    {
        return $query->published()
            ->where(function ($q) use ($userId) {
                $q->where('type', 'general')
                    ->orWhere(function ($q2) use ($userId) {
                        $q2->where('type', 'course')
                            ->whereHas('course.enrollments', function ($q3) use ($userId) {
                                $q3->where('user_id', $userId);
                            });
                    });
            });
    }
}
