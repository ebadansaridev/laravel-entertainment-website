@extends('layout.app')

@section('content')
<div class="container">
    <h2>All Music</h2>

    <!-- @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif -->

    <a href="{{ route('musics.create') }}" class="btn btn-primary mb-3">+ Add New Music</a>

    <div class="row">
        @forelse ($musics as $music)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="{{ asset('storage/' . $music->thumbnail) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Thumbnail">
                    
                    <div class="card-body">
                        <h5 class="card-title">{{ $music->title }}
                            @if($music->is_new)
                                <span class="badge bg-danger">New</span>
                            @endif
                        </h5>
                        <p><strong>Artist:</strong> {{ $music->artist->name ?? 'N/A' }}</p>
                        <p><strong>Album:</strong> {{ $music->album->name ?? 'N/A' }}</p>
                        <p><strong>Genre:</strong> {{ $music->genre->name ?? 'N/A' }}</p>
                        <p><strong>Language:</strong> {{ $music->language->name ?? 'N/A' }}</p>
                        <p><strong>Year:</strong> {{ $music->year->year ?? 'N/A' }}</p>

                        <audio controls class="w-100 mt-2">
                            <source src="{{ asset('storage/' . $music->audio) }}" type="audio/mpeg">
                            Your browser does not support the audio tag.
                        </audio>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('musics.edit', $music->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        
                        <form action="{{ route('musics.destroy', $music->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this music?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>No music found.</p>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $musics->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
