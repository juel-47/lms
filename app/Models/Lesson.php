<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'type',
        'content',
        'video_path',
        'hls_path',
        'duration',
        'is_preview',
        'section_id',
        'sort_order',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function progress()
    {
        return $this->hasOne(LessonProgress::class)->where('user_id', auth('web')->id());
    }
}
