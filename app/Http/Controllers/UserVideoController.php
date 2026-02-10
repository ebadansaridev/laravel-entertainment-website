<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Genre;
use App\Models\Language;
use App\Models\Year;
use App\Models\Artist;
use App\Models\Album;

class UserVideoController extends Controller
{
    public function publicIndex(Request $request)
{
    $query = Video::query();

    // Search by title
    if ($request->filled('title')) {
        $query->where('title', 'like', '%' . $request->title . '%');
    }

    // Search by artist name
    if ($request->filled('artist_name')) {
        $query->whereHas('artist', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->artist_name . '%');
        });
    }

    // Search by album name
    if ($request->filled('album_name')) {
        $query->whereHas('album', function ($q) use ($request) {
            $q->where('title', 'like', '%' . $request->album_name . '%');
        });
    }

    // Search by year value
    if ($request->filled('year_value')) {
        $query->whereHas('year', function ($q) use ($request) {
            $q->where('year', 'like', '%' . $request->year_value . '%');
        });
    }

    // Dropdown filters
    if ($request->filled('genre')) {
        $query->where('genre_id', $request->genre);
    }

    if ($request->filled('language')) {
        $query->where('language_id', $request->language);
    }

    if ($request->filled('year')) {
        $query->where('year_id', $request->year);
    }

    if ($request->filled('artist')) {
        $query->where('artist_id', $request->artist);
    }

    if ($request->filled('album')) {
        $query->where('album_id', $request->album);
    }

    $videos = $query->latest()->get();

    // Data for dropdowns
    $genres = Genre::all();
    $languages = Language::all();
    $years = Year::all();
    $artists = Artist::all();
    $albums = Album::all();

    return view('pages.videos', compact('videos', 'genres', 'languages', 'years', 'artists', 'albums'));
}

}
