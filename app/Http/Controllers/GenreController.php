<?php
namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;



class GenreController extends Controller
{
    public function index() {
        $genres = genre::all();
        return view('genres.index', compact('genres'));
    }

    public function create() {
        return view('genres.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:genres',
    ]);

    genre::create([
        'name' => $request->name,
    ]);

    return redirect()->route('genres.index')->with('success', 'genre created successfully!');
}


    public function edit(genre $genre) {
        return view('genres.edit', compact('genre'));
    }

    public function update(Request $request, genre $genre) {
        $request->validate(['name' => 'required|unique:genres,name,' . $genre->id]);
        $genre->update($request->all());
        return redirect()->route('genres.index')->with('success', 'genre updated!');
    }

    public function destroy(genre $genre) {
        $genre->delete();
        return redirect()->route('genres.index')->with('success', 'genre deleted!');
    }
}
