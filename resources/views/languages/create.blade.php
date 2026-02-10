@extends('layout.app')

@section('content')
<div class="container">
    <h2>Add New language</h2>
    <form action="{{ route('languages.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>language Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <br>
        <button class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
