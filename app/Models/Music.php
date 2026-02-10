<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    // 👇 Add this line to fix the table name issue
    protected $table = 'musics';

    // 👇 Add fields you want to allow for mass-assignment (during create/update)
    protected $fillable = [
        'title', 'file', 'album_id', 'artist_id', 'genre_id', 'language_id', 'year_id'
    ];

    // Relationships
    public function album()    { return $this->belongsTo(Album::class); }
    public function artist()   { return $this->belongsTo(Artist::class); }
    public function genre()    { return $this->belongsTo(Genre::class); }
    public function language() { return $this->belongsTo(Language::class); }
    public function year()     { return $this->belongsTo(Year::class); }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

}
