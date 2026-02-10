@extends('layout.app')

@section('content')
<div class="container">
    <h2>artists List</h2>
    <a href="{{ route('artists.create') }}" class="btn btn-success mb-2">Add artist</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Artist Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($artists as $artist)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $artist->name }}</td>
                <td>
                    <a href="{{ route('artists.edit', $artist->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('artists.destroy', $artist->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this artist?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
