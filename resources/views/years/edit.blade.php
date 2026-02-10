@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit year</h2>
    <form action="{{ route('years.update', $year->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>year Name:</label>
            <input type="text" name="year" class="form-control" value="{{ $year->year }}" required>
        </div>
        <br>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
