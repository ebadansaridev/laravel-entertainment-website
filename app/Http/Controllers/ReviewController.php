<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Music;

class ReviewController extends Controller
{
    

public function storeMusicReview(Request $request, $id)
{
    $request->validate([
        'review' => 'required|string|max:1000',
        'rating' => 'required|integer|min:1|max:5',
    ]);

    Review::create([
        'user_id' => auth()->id(),
        'music_id' => $id,
        'review' => $request->review,
        'rating' => $request->rating,
    ]);

    return redirect()->back()->with('success', 'Review added successfully!');
}

public function storeVideoReview(Request $request, $id)
{
    $request->validate([
        'review' => 'required|string|max:1000',
        'rating' => 'required|integer|min:1|max:5',
    ]);

    Review::create([
        'user_id' => auth()->id(),
        'video_id' => $id,
        'review' => $request->review,
        'rating' => $request->rating,
    ]);

    return redirect()->back()->with('success', 'Review added successfully!');
}

}
