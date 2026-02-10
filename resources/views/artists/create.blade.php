@extends('layout.app')

@section('content')
<div class="container">
    <h2>Add New artist</h2>
    <form action="{{ route('artists.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>artist Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <br>
        <button class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
