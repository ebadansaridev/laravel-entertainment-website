@extends('layout.app')

@section('content')
<div class="container">
    <h2>years List</h2>
    <a href="{{ route('years.create') }}" class="btn btn-success mb-2">Add year</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>year Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($years as $year)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $year->year }}</td>
                <td>
                    <a href="{{ route('years.edit', $year->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('years.destroy', $year->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this year?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
