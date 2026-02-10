<?php
namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class artistController extends Controller
{
    public function index() {
        $artists = artist::all();
        return view('artists.index', compact('artists'));
    }

    public function create() {
        return view('artists.create');
    }

        public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:artists',
        ]);

        Artist::create([
            'name' => $request->name,
        ]);

        return redirect()->route('artists.index')->with('success', 'Artist created successfully!');
    }


    public function edit(artist $artist) {
        return view('artists.edit', compact('artist'));
    }

    public function update(Request $request, artist $artist) {
        $request->validate(['name' => 'required|unique:artists,name,' . $artist->id]);
        $artist->update($request->all());
        return redirect()->route('artists.index')->with('success', 'artist updated!');
    }

    public function destroy(artist $artist) {
        $artist->delete();
        return redirect()->route('artists.index')->with('success', 'artist deleted!');
    }
}
