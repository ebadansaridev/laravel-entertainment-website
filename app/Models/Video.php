<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
    'title', 'description', 'thumbnail', 'video',
    'album_id', 'artist_id', 'genre_id', 'language_id', 'year_id', 'is_new',
    ];
    public function artist() {
        return $this->belongsTo(Artist::class);
    }

    public function album() {
        return $this->belongsTo(Album::class);
    }

    public function year() {
        return $this->belongsTo(Year::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function language() 
    { 
        return $this->belongsTo(Language::class); 
    }

}
