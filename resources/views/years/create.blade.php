@extends('layout.app')

@section('content')
<div class="container">
    <h2>Add New year</h2>
    <form action="{{ route('years.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>year Name:</label>
            <input type="number" name="year" class="form-control" required>
        </div>
        <br>
        <button class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
