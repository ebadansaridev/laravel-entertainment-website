@extends('layout.app')

@section('content')
<div class="container">
    <h2>Albums List</h2>
    <a href="{{ route('albums.create') }}" class="btn btn-success mb-2">Add Album</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Album Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($albums as $album)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $album->name }}</td>
                <td>
                    <a href="{{ route('albums.edit', $album->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('albums.destroy', $album->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this album?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
