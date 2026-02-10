@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit Album</h2>
    <form action="{{ route('albums.update', $album->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Album Name:</label>
            <input type="text" name="name" class="form-control" value="{{ $album->name }}" required>
        </div>
        <br>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
