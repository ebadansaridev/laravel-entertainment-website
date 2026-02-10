@extends('layout.app')

@section('content')
<div class="container">
    <h2>languages List</h2>
    <a href="{{ route('languages.create') }}" class="btn btn-success mb-2">Add language</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>language Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($languages as $language)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $language->name }}</td>
                <td>
                    <a href="{{ route('languages.edit', $language->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('languages.destroy', $language->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this language?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
