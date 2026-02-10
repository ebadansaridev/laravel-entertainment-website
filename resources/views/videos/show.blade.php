@extends('layouts.app')

@section('content')
@auth
    {{-- Show Add/Update Review & Rating Form --}}
@else
    <p class="text-center mt-2">Please <a href="{{ route('login.form') }}">login</a> to post review or rating.</p>
@endauth

<div class="container py-5">
    <h2 class="text-success mb-2">{{ $video->title }}</h2>
    <p><strong>Artist:</strong> {{ $video->artist->name ?? 'Unknown' }}</p>
    <p><strong>Album:</strong> {{ $video->album->name ?? 'Unknown' }}</p>

    <video controls class="w-100 my-3" height="400">
        <source src="{{ asset('storage/' . $video->video) }}" type="video/mp4">
    </video>

    <a href="{{ asset('storage/' . $video->video) }}" download class="btn btn-outline-success">
        Download Video
    </a>
</div>
@if(auth()->check())
<div class="container">
    <form action="{{ route('video.review.store', $video->id) }}" method="POST">
        @csrf
        <div>
            <label for="rating">Rating (1 to 5):</label>
            <select name="rating" required>
                <option value="">Select</option>
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>
        <div class="mb-3">
            <label for="review">Your Review</label>
            <textarea name="review" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Review</button>
    </form>
</div>
@else
    <p class="text-center"><a href="{{ route('login') }}">Login</a> to post a review.</p>
@endif
<h5 class="text-center">Reviews:</h5>
@forelse($video->reviews as $review)
    <div class="border p-2 mt-4 ms-5 me-5 mb-4">
        <strong>{{ $review->user->name }}</strong> <br>
        <small>{{ $review->created_at->diffForHumans() }}</small>
        <p>{{ $review->review }}</p>
        <p>
    Rating:
    @for ($i = 1; $i <= 5; $i++)
        @if ($i <= $review->rating)
            <span style="color: gold;">&#9733;</span> {{-- filled star --}}
        @else
            <span style="color: lightgray;">&#9733;</span> {{-- empty star --}}
        @endif
    @endfor
</p>
    </div>
@empty
    <p class="text-center">No reviews yet.</p>
@endforelse

@endsection
