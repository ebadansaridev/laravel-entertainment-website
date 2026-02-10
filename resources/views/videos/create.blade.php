@extends('layout.app')

@section('content')
<div class="container">
    <h2>Add New Video</h2>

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

    <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Title:</label>
            <input type="text" name="title" class="form-control" required value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label>Description:</label>
            <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Thumbnail:</label>
            <input type="file" name="thumbnail" class="form-control" accept="image/*" required>
        </div>

        <div class="mb-3">
            <label>Video File (MP4, MKV, AVI):</label>
            <input type="file" name="video" class="form-control" accept="video/*" required>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Album:</label>
                <select name="album_id" class="form-control" required>
                    <option value="">-- Select Album --</option>
                    @foreach ($albums as $album)
                        <option value="{{ $album->id }}">{{ $album->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Artist:</label>
                <select name="artist_id" class="form-control" required>
                    <option value="">-- Select Artist --</option>
                    @foreach ($artists as $artist)
                        <option value="{{ $artist->id }}">{{ $artist->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Genre:</label>
                <select name="genre_id" class="form-control" required>
                    <option value="">-- Select Genre --</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Language:</label>
                <select name="language_id" class="form-control" required>
                    <option value="">-- Select Language --</option>
                    @foreach ($languages as $language)
                        <option value="{{ $language->id }}">{{ $language->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Year:</label>
                <select name="year_id" class="form-control" required>
                    <option value="">-- Select Year --</option>
                    @foreach ($years as $year)
                        <option value="{{ $year->id }}">{{ $year->year }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_new" class="form-check-input" id="is_new">
            <label class="form-check-label" for="is_new">Mark as New</label>
        </div>

        <button type="submit" class="btn btn-success">Upload Video</button>
    </form>
</div>
@endsection
