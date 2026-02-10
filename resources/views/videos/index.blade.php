@extends('layout.app')

@section('content')
<div class="container">
    <h2>All Videos</h2>

    <!-- @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif -->

    <a href="{{ route('videos.create') }}" class="btn btn-primary mb-3">Add New Video</a>

    <div class="row">
        @foreach($videos as $video)
            <div class="col-md-4">
                <div class="card mb-4">
                    <img src="{{ asset('storage/' . $video->thumbnail) }}" class="card-img-top" height="180">
                    <div class="card-body">
                        <h5 class="card-title">{{ $video->title }}</h5>
                        <p>{{ \Illuminate\Support\Str::limit($video->description, 100) }}</p>
                        <video src="{{ asset('storage/' . $video->video) }}" controls width="100%"></video>
                        <a href="{{ route('videos.edit', $video->id) }}" class="btn btn-sm btn-warning mt-2">Edit</a>
                        <form action="{{ route('videos.destroy', $video->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger mt-2" onclick="return confirm('Delete this video?')">Delete</button>
                        </form>
                        @if($video->is_new)
                            <span class="badge bg-success mt-2">New</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

{{ $videos->links('pagination::bootstrap-4') }}</div>
@endsection
