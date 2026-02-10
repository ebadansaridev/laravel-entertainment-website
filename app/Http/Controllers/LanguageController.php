<?php
namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class languageController extends Controller
{
    public function index() {
        $languages = language::all();
        return view('languages.index', compact('languages'));
    }

    public function create() {
        return view('languages.create');
    }

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:languages',
    ]);

    language::create([
        'name' => $request->name,
    ]);

    return redirect()->route('languages.index')->with('success', 'language created successfully!');
}


    public function edit(language $language) {
        return view('languages.edit', compact('language'));
    }

    public function update(Request $request, language $language) {
        $request->validate(['name' => 'required|unique:languages,name,' . $language->id]);
        $language->update($request->all());
        return redirect()->route('languages.index')->with('success', 'language updated!');
    }

    public function destroy(language $language) {
        $language->delete();
        return redirect()->route('languages.index')->with('success', 'language deleted!');
    }
}
