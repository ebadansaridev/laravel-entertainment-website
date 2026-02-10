<!DOCTYPE html>
<html>
<head>
    <title>Entertainment CMS</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">SOUND Media</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="{{ route('musics.index') }}">Music</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('videos.index') }}">Videos</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('albums.index') }}">Albums</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('artists.index') }}">Artists</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('genres.index') }}">Genres</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('languages.index') }}">Languages</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('years.index') }}">Years</a></li>
                {{-- Add links for Music, Videos, Admin, Login/Logout later --}}
            </ul>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
    </div>

    {{-- Main Page Content --}}
    <div class="container mb-5">
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
