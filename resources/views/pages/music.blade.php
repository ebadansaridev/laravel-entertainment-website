@extends('layouts.app')

@section('mainmusic')
<div class="container">
    <h2 class="mt-4 mb-4 text-center">Explore Music</h2>
    <form action="{{ route('musics_index') }}" method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
        <input type="text" name="title" class="form-control" placeholder="Search by Song Title" value="{{ request('title') }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="artist_name" class="form-control" placeholder="Search by Artist Name" value="{{ request('artist_name') }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="album_name" class="form-control" placeholder="Search by Album Title" value="{{ request('album_name') }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="year_value" class="form-control" placeholder="Search by Year" value="{{ request('year_value') }}">
    </div>
    <div class="col-md-12 d-flex justify-content-center">
        <button type="submit" class="btn btn-primary">Search</button>
    </div>
</form>


    {{-- Filter Form --}}
    <form method="GET" action="{{ route('musics_index') }}" class="row g-2 mb-4">
        <div class="col-md-2">
            <select name="genre" class="form-select">
                <option value="">All Genres</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}" {{ request('genre') == $genre->id ? 'selected' : '' }}>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="language" class="form-select">
                <option value="">All Languages</option>
                @foreach ($languages as $language)
                    <option value="{{ $language->id }}" {{ request('language') == $language->id ? 'selected' : '' }}>
                        {{ $language->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="year" class="form-select">
                <option value="">All Years</option>
                @foreach ($years as $year)
                    <option value="{{ $year->id }}" {{ request('year') == $year->id ? 'selected' : '' }}>
                        {{ $year->year }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="artist" class="form-select">
                <option value="">All Artists</option>
                @foreach ($artists as $artist)
                    <option value="{{ $artist->id }}" {{ request('artist') == $artist->id ? 'selected' : '' }}>
                        {{ $artist->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="album" class="form-select">
                <option value="">All Albums</option>
                @foreach ($albums as $album)
                    <option value="{{ $album->id }}" {{ request('album') == $album->id ? 'selected' : '' }}>
                        {{ $album->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    {{-- Music List --}}
    @if ($musics->count() > 0)
        <div class="row">
    @foreach ($musics as $music)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">
                @if($music->thumbnail)
                    <img src="{{ asset('storage/' . $music->thumbnail) }}"class="card-img-top img-fluid object-fit-cover"
                    alt="{{ $music->title }}" style="height: 200px; object-fit: cover;">
                @else
                    <img src="{{ asset('assets/img/default-music.png') }}" class="card-img-top" alt="Default Thumbnail">
                @endif

                <div class="card-body d-flex flex-column">
                    <a href="{{ route('songs.show', $music->id) }}">
                        <h5 class="text-success">{{ $music->title }}</h5>
                    </a>
                    <p class="text-muted small mb-1">
                        <strong>Artist:</strong> {{ $music->artist->name ?? 'Unknown' }}<br>
                        <strong>Album:</strong> {{ $music->album->title ?? 'Unknown' }}
                    </p>

                    <audio controls class="w-100 mb-2">
                        <source src="{{ asset('storage/' . $music->audio) }}" type="audio/mpeg">
                        Your browser does not support the audio tag.
                    </audio>
                    <a class="text-center" href="{{ asset('storage/' . $music->audio) }}" download>
                        <img src="{{ asset('assets/img/download.png') }}" alt="Download" style="width: 24px; height: 24px;">
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>

    @else
        <p class="text-center text-muted">No music found with selected filters.</p>
    @endif
</div>
@endsection
