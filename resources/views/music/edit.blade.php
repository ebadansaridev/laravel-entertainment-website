@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit Music</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('musics.update', $music->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $music->title) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required>{{ old('description', $music->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Current Thumbnail</label><br>
            <img src="{{ asset('storage/' . $music->thumbnail) }}" width="120" class="mb-2">
            <input type="file" name="thumbnail" class="form-control">
        </div>

        <div class="mb-3">
            <label>Current Audio</label><br>
            <audio controls>
                <source src="{{ asset('storage/' . $music->audio) }}" type="audio/mpeg">
            </audio>
            <input type="file" name="audio" class="form-control mt-2">
        </div>

        <div class="mb-3">
            <label>Album</label>
            <select name="album_id" class="form-control" required>
                <option value="">Select Album</option>
                @foreach($albums as $album)
                    <option value="{{ $album->id }}" {{ $music->album_id == $album->id ? 'selected' : '' }}>
                        {{ $album->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Artist</label>
            <select name="artist_id" class="form-control" required>
                <option value="">Select Artist</option>
                @foreach($artists as $artist)
                    <option value="{{ $artist->id }}" {{ $music->artist_id == $artist->id ? 'selected' : '' }}>
                        {{ $artist->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Genre</label>
            <select name="genre_id" class="form-control" required>
                <option value="">Select Genre</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre->id }}" {{ $music->genre_id == $genre->id ? 'selected' : '' }}>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Language</label>
            <select name="language_id" class="form-control" required>
                <option value="">Select Language</option>
                @foreach($languages as $language)
                    <option value="{{ $language->id }}" {{ $music->language_id == $language->id ? 'selected' : '' }}>
                        {{ $language->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Year</label>
            <select name="year_id" class="form-control" required>
                <option value="">Select Year</option>
                @foreach($years as $year)
                    <option value="{{ $year->id }}" {{ $music->year_id == $year->id ? 'selected' : '' }}>
                        {{ $year->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_new" class="form-check-input" id="is_new" {{ $music->is_new ? 'checked' : '' }}>
            <label class="form-check-label" for="is_new">Mark as New</label>
        </div>

        <button type="submit" class="btn btn-success">Update Music</button>
        <a href="{{ route('musics.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
