@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit Video: {{ $video->title }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('videos.update', $video->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title:</label>
            <input type="text" name="title" class="form-control" required value="{{ old('title', $video->title) }}">
        </div>

        <div class="mb-3">
            <label>Description:</label>
            <textarea name="description" class="form-control" rows="3" required>{{ old('description', $video->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Current Thumbnail:</label><br>
            <img src="{{ asset('storage/' . $video->thumbnail) }}" width="200" class="mb-2">
            <input type="file" name="thumbnail" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label>Current Video:</label><br>
            <video src="{{ asset('storage/' . $video->video) }}" controls width="100%"></video>
            <input type="file" name="video" class="form-control mt-2" accept="video/*">
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Album:</label>
                <select name="album_id" class="form-control" required>
                    @foreach ($albums as $album)
                        <option value="{{ $album->id }}" {{ $album->id == $video->album_id ? 'selected' : '' }}>
                            {{ $album->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Artist:</label>
                <select name="artist_id" class="form-control" required>
                    @foreach ($artists as $artist)
                        <option value="{{ $artist->id }}" {{ $artist->id == $video->artist_id ? 'selected' : '' }}>
                            {{ $artist->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Genre:</label>
                <select name="genre_id" class="form-control" required>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}" {{ $genre->id == $video->genre_id ? 'selected' : '' }}>
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Language:</label>
                <select name="language_id" class="form-control" required>
                    @foreach ($languages as $language)
                        <option value="{{ $language->id }}" {{ $language->id == $video->language_id ? 'selected' : '' }}>
                            {{ $language->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Year:</label>
                <select name="year_id" class="form-control" required>
                    @foreach ($years as $year)
                        <option value="{{ $year->id }}" {{ $year->id == $video->year_id ? 'selected' : '' }}>
                            {{ $year->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_new" class="form-check-input" id="is_new" {{ $video->is_new ? 'checked' : '' }}>
            <label class="form-check-label" for="is_new">Mark as New</label>
        </div>

        <button type="submit" class="btn btn-primary">Update Video</button>
    </form>
</div>
@endsection
