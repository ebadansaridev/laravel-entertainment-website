<?php
namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class AlbumController extends Controller
{
    public function index() {
        $albums = Album::all();
        return view('albums.index', compact('albums'));
    }

    public function create() {
        return view('albums.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:albums',
    ]);

    album::create([
        'name' => $request->name,
    ]);

    return redirect()->route('albums.index')->with('success', 'album created successfully!');
}


    public function edit(Album $album) {
        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album) {
        $request->validate(['name' => 'required|unique:albums,name,' . $album->id]);
        $album->update($request->all());
        return redirect()->route('albums.index')->with('success', 'Album updated!');
    }

    public function destroy(Album $album) {
        $album->delete();
        return redirect()->route('albums.index')->with('success', 'Album deleted!');
    }
}
