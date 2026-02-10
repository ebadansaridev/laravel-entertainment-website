@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit genre</h2>
    <form action="{{ route('genres.update', $genre->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>genre Name:</label>
            <input type="text" name="name" class="form-control" value="{{ $genre->name }}" required>
        </div>
        <br>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
