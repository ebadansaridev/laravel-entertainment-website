@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit artist</h2>
    <form action="{{ route('artists.update', $artist->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>artist Name:</label>
            <input type="text" name="name" class="form-control" value="{{ $artist->name }}" required>
        </div>
        <br>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
