@extends('layout.app')

@section('content')
<div class="container">
    <h2>genres List</h2>
    <a href="{{ route('genres.create') }}" class="btn btn-success mb-2">Add genre</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>genre Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($genres as $genre)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $genre->name }}</td>
                <td>
                    <a href="{{ route('genres.edit', $genre->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('genres.destroy', $genre->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this genre?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
