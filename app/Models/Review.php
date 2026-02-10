<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function music()
    {
        return $this->belongsTo(Music::class);
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    protected $fillable = [
    'user_id',
    'music_id',
    'video_id',
    'review',
    'rating',
    ];
}
