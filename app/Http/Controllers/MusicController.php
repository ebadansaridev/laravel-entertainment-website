<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;


use App\Models\Music;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Language;
use App\Models\Year;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    // INDEX
    public function index()
    {
        $musics = Music::with(['album', 'artist', 'genre', 'language', 'year'])->latest()->paginate(10);
        return view('music.index', compact('musics'));
    }

    // CREATE
    public function create()
    {
        return view('music.create', [
            'albums' => Album::all(),
            'artists' => Artist::all(),
            'genres' => Genre::all(),
            'languages' => Language::all(),
            'years' => Year::all(),
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'audio' => 'required|mimes:mp3,wav',
            'album_id' => 'required',
            'artist_id' => 'required',
            'genre_id' => 'required',
            'language_id' => 'required',
            'year_id' => 'required',
        ]);

        $music = new Music();
        $music->title = $request->title;
        $music->description = $request->description;
        $music->album_id = $request->album_id;
        $music->artist_id = $request->artist_id;
        $music->genre_id = $request->genre_id;
        $music->language_id = $request->language_id;
        $music->year_id = $request->year_id;
        $music->is_new = $request->has('is_new');

        // Upload thumbnail
        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail')->store('thumbnails', 'public');
            $music->thumbnail = $image;
        }

        // Upload audio
        if ($request->hasFile('audio')) {
            $audio = $request->file('audio')->store('audios', 'public');
            $music->audio = $audio;
        }

        $music->save();

        return redirect()->route('musics.index')->with('success', 'Music added successfully.');
    }

    // EDIT
    public function edit($id)
    {
        $music = Music::findOrFail($id);
        return view('music.edit', [
            'music' => $music,
            'albums' => Album::all(),
            'artists' => Artist::all(),
            'genres' => Genre::all(),
            'languages' => Language::all(),
            'years' => Year::all(),
        ]);
    }

        public function show($id)
    {
        $music = Music::with(['artist', 'album', 'genre', 'language', 'year'])->findOrFail($id);
        return view('music.show', compact('music'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $music = Music::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'audio' => 'nullable|mimes:mp3,wav',
            'album_id' => 'required',
            'artist_id' => 'required',
            'genre_id' => 'required',
            'language_id' => 'required',
            'year_id' => 'required',
        ]);

        $music->title = $request->title;
        $music->description = $request->description;
        $music->album_id = $request->album_id;
        $music->artist_id = $request->artist_id;
        $music->genre_id = $request->genre_id;
        $music->language_id = $request->language_id;
        $music->year_id = $request->year_id;
        $music->is_new = $request->has('is_new');

        // Update thumbnail
        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail')->store('thumbnails', 'public');
            $music->thumbnail = $image;
        }

        // Update audio
        if ($request->hasFile('audio')) {
            $audio = $request->file('audio')->store('audios', 'public');
            $music->audio = $audio;
        }

        $music->save();

        return redirect()->route('musics.index')->with('success', 'Music updated successfully.');
    }

    // DELETE


public function destroy($id)
{
    $music = Music::findOrFail($id);

    // Delete thumbnail
    if ($music->thumbnail && Storage::disk('public')->exists($music->thumbnail)) {
        Storage::disk('public')->delete($music->thumbnail);
    }

    // Delete audio
    if ($music->audio && Storage::disk('public')->exists($music->audio)) {
        Storage::disk('public')->delete($music->audio);
    }

    $music->delete();

    return redirect()->route('musics.index')->with('success', 'Music deleted successfully.');
}

// PUBLIC PAGE
public function publicIndex(Request $request)
{
    $query = Music::query();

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

    // Dropdown filters (already working)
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

    $musics = $query->latest()->get();

    // Dropdown data
    $genres = Genre::all();
    $languages = Language::all();
    $years = Year::all();
    $artists = Artist::all();
    $albums = Album::all();

    return view('pages.music', compact('musics', 'genres', 'languages', 'years', 'artists', 'albums'));
}


    public function latestFive()
{
    return Music::latest()->take(5)->get();
}

}
