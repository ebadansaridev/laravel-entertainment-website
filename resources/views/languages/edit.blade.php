@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit language</h2>
    <form action="{{ route('languages.update', $language->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>language Name:</label>
            <input type="text" name="name" class="form-control" value="{{ $language->name }}" required>
        </div>
        <br>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
