<?php
namespace App\Http\Controllers;

use App\Models\Year;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class yearController extends Controller
{
    public function index() {
        $years = year::all();
        return view('years.index', compact('years'));
    }

    public function create() {
        return view('years.create');
    }

public function store(Request $request)
{
    $request->validate([
        'year' => 'required|unique:years'
    ]);

    Year::create([
        'year' => $request->year
    ]);

    return redirect()->route('years.index')->with('success', 'Year created successfully!');
}



    public function edit(year $year) {
        return view('years.edit', compact('year'));
    }

    public function update(Request $request, Year $year)
{
    $request->validate([
        'year' => 'required|unique:years,year,' . $year->id,
    ]);

    $year->update([
        'year' => $request->year,
    ]);

    return redirect()->route('years.index')->with('success', 'Year updated!');
}


    public function destroy(year $year) {
        $year->delete();
        return redirect()->route('years.index')->with('success', 'year deleted!');
    }
}
