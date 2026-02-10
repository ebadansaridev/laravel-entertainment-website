@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 mt-4 text-center">Explore Videos</h2>
<form action="{{ route('videos_index') }}" method="GET" class="row g-3 mb-4">
    {{-- Search Fields --}}
    <div class="col-md-3">
        <input type="text" name="title" class="form-control" placeholder="Search by Title" value="{{ request('title') }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="artist_name" class="form-control" placeholder="Search by Artist" value="{{ request('artist_name') }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="album_name" class="form-control" placeholder="Search by Album" value="{{ request('album_name') }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="year_value" class="form-control" placeholder="Search by Year" value="{{ request('year_value') }}">
    </div>

    {{-- Dropdown Filters --}}
    <div class="col-md-2">
        <select name="genre" class="form-control">
            <option value="">All Genres</option>
            @foreach($genres as $genre)
                <option value="{{ $genre->id }}" {{ request('genre') == $genre->id ? 'selected' : '' }}>{{ $genre->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="language" class="form-control">
            <option value="">All Languages</option>
            @foreach($languages as $language)
                <option value="{{ $language->id }}" {{ request('language') == $language->id ? 'selected' : '' }}>{{ $language->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="year" class="form-control">
            <option value="">All Years</option>
            @foreach($years as $year)
                <option value="{{ $year->id }}" {{ request('year') == $year->id ? 'selected' : '' }}>{{ $year->year }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="album" class="form-control">
            <option value="">All Albums</option>
            @foreach($albums as $album)
                <option value="{{ $album->id }}" {{ request('album') == $album->id ? 'selected' : '' }}>{{ $album->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="artist" class="form-control">
            <option value="">All Artists</option>
            @foreach($artists as $artist)
                <option value="{{ $artist->id }}" {{ request('artist') == $artist->id ? 'selected' : '' }}>{{ $artist->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">Apply Filters</button>
    </div>
</form>


    @if ($videos->count())
        <div class="row">
            @foreach ($videos as $video)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($video->thumbnail)
                            <img src="{{ asset('storage/' . $video->thumbnail) }}" class="card-img-top" alt="{{ $video->title }}"style="height: 180px; object-fit: cover;">
                        @endif
                    
                        <div class="card-body">
                            <a href="{{ route('videos.show', $video->id) }}">
                                <h5 class="text-success mb-4">{{ $video->title }}</h5>
                            </a>

                            <video controls width="100%" height="200px" style="object-fit: cover;">
                                <source src="{{ asset('storage/' . $video->video) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            <a class="text-center" href="{{ asset('storage/' . $video->video) }}" download>
                            <img src="{{ asset('assets/img/download.png') }}" alt="Download" style="width: 24px; height: 24px;">
                            </a>
                        </div>
                        
                    </div>
                </div>
            @endforeach
            
        </div>
    @else
        <p class="text-muted text-center">No videos available.</p>
    @endif
</div>
@endsection
