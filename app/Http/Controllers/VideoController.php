<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use App\Models\Video;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Language;
use App\Models\Year;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->paginate(9);
        return view('videos.index', compact('videos'));
    }

    public function create()
    {
        return view('videos.create', [
            'albums' => Album::all(),
            'artists' => Artist::all(),
            'genres' => Genre::all(),
            'languages' => Language::all(),
            'years' => Year::all(),
        ]);
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'video' => 'required|mimes:mp4,mkv,avi|max:102400', // 100MB
        'album_id' => 'required|exists:albums,id',
        'artist_id' => 'required|exists:artists,id',
        'genre_id' => 'required|exists:genres,id',
        'language_id' => 'required|exists:languages,id',
        'year_id' => 'required|exists:years,id',
    ]);

    $data = $request->only([
        'title', 'description', 'album_id', 'artist_id',
        'genre_id', 'language_id', 'year_id'
    ]);

    // Upload thumbnail
    if ($request->hasFile('thumbnail')) {
        $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        $data['thumbnail'] = $thumbnailPath;
    }

    // Upload video
    if ($request->hasFile('video')) {
        $videoPath = $request->file('video')->store('videos', 'public');
        $data['video'] = $videoPath;
    }

    // Optional checkbox
    $data['is_new'] = $request->has('is_new');

    \App\Models\Video::create($data);

    return redirect()->route('videos.index')->with('success', 'Video uploaded successfully!');
}

    public function show($id)
    {
        $video = Video::with(['artist', 'album', 'genre', 'language', 'year'])->findOrFail($id);
        return view('videos.show', compact('video'));
    }

    public function edit(Video $video)
    {
        return view('videos.edit', [
            'video' => $video,
            'albums' => Album::all(),
            'artists' => Artist::all(),
            'genres' => Genre::all(),
            'languages' => Language::all(),
            'years' => Year::all(),
        ]);
    }

    public function update(Request $request, Video $video)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image',
            'video' => 'nullable|mimes:mp4,mkv,avi',
            'album_id' => 'required|exists:albums,id',
            'artist_id' => 'required|exists:artists,id',
            'genre_id' => 'required|exists:genres,id',
            'language_id' => 'required|exists:languages,id',
            'year_id' => 'required|exists:years,id',
        ]);

        $data = $request->only(['title', 'description', 'album_id', 'artist_id', 'genre_id', 'language_id', 'year_id']);
        $data['is_new'] = $request->has('is_new');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('videos', 'public');
        }

        $video->update($data);

        return redirect()->route('videos.index')->with('success', 'Video updated successfully!');
    }

    public function destroy(Video $video)
{
    // Delete thumbnail file from storage
    if ($video->thumbnail && Storage::disk('public')->exists($video->thumbnail)) {
        Storage::disk('public')->delete($video->thumbnail);
    }

    // Delete video file from storage
    if ($video->video && Storage::disk('public')->exists($video->video)) {
        Storage::disk('public')->delete($video->video);
    }

    // Delete from database
    $video->delete();

    return redirect()->route('videos.index')->with('success', 'Video deleted successfully!');
}

    public function latestFive()
{
    return Video::latest()->take(5)->get();
}

}
