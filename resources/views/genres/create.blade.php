@extends('layout.app')

@section('content')
<div class="container">
    <h2>Add New genre</h2>
    <form action="{{ route('genres.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>genre Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <br>
        <button class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
