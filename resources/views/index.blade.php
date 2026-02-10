@extends('layouts.app')

@section('content')

@if (session('error'))
    <div style="color: red; text-align:center; margin-top:10px;">
        {{ session('error') }}
    </div>
@endif

<!-- Hero section -->
	<section class="hero-section">
		<div class="hero-slider owl-carousel">
			<div class="hs-item">
				<div class="container">
					<div class="row">
						<div class="col-lg-6">
							<div class="hs-text">
								<h2><span>Music</span>for everyone.</h2>
								<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. </p>
								<a href="#" class="site-btn">Listen Now</a>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="hr-img">
								<img src="{{ asset('assets/img/hero-bg.png') }}" alt="">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="hs-item">
				<div class="container">
					<div class="row">
						<div class="col-lg-6">
							<div class="hs-text">
								<h2><span>Listen </span> to new music.</h2>
								<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. </p>
								<a href="#" class="site-btn">Artists</a>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="hr-img">
								<img src="{{ asset('assets/img/hero-bg.png') }}" alt="">
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Hero section end -->
<div class="container my-5">
    <h2 class="mb-4 text-center">🎵 Latest Music</h2>
    <div class="row">
        @foreach ($latestMusics as $music)
            <div class="col-5th mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $music->thumbnail ? asset('storage/' . $music->thumbnail) : asset('assets/img/default-music.png') }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <a href="{{ route('songs.show', $music->id) }}">
							<h5 class="text-success">{{ $music->title }}</h5>
						</a>
                        <p class="text-muted small mb-1">
                            <strong>Artist:</strong> {{ $music->artist->name ?? 'Unknown' }}
                        </p>
                        <audio controls class="w-100 mb-2">
                            <source src="{{ asset('storage/' . $music->audio) }}" type="audio/mpeg">
                        </audio>
                        <a class="text-center" href="{{ asset('storage/' . $music->audio) }}" download>
                        <img src="{{ asset('assets/img/download.png') }}" alt="Download" style="width: 24px; height: 24px;">
                    	</a>
                    </div>
                </div>
            </div>
        @endforeach
		<div class="text-center mt-2">
        <a href="{{ url('/user/musics') }}" class="btn btn-outline-success">View All Musics</a>
    	</div>
    </div>

    <hr class="my-5">

    <h2 class="mb-4 text-center">🎬 Latest Videos</h2>
    <div class="row">
        @foreach ($latestVideos as $video)
            <div class="col-5th mb-4">
                <div class="card h-100 shadow-sm">
                    <video controls width="100%" height="200px" style="object-fit: cover;">
                        <source src="{{ asset('storage/' . $video->video) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <div class="card-body">
                        <a href="{{ route('videos.show', $video->id) }}">
							<h5 class="text-success">{{ $video->title }}</h5>
						</a>

                        <p class="text-muted small">
                            <strong>Artist:</strong> {{ $video->artist->name ?? 'Unknown' }}
                        </p>
                        <a href="{{ asset('storage/' . $video->video) }}" download>
                            <img src="{{ asset('assets/img/download.png') }}" alt="Download" style="width: 24px;">
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
		<div class="text-center mt-2">
        <a href="{{ route('videos_index') }}" class="btn btn-outline-success">View All Videos</a>
    </div>
    </div>
</div>

	<!-- Intro section -->
	<section class="intro-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="section-title">
						<h2>Unlimited Access to 100K tracks</h2>
					</div>
				</div>
				<div class="col-lg-6">
					<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum sus-pendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida.</p>
					<a href="#" class="site-btn">Try it now</a>
				</div>
			</div>
		</div>
	</section>
	<!-- Intro section end -->

	<!-- How section -->
	<section class="how-section spad set-bg" data-setbg="img/how-to-bg.jpg">
		<div class="container text-white">
			<div class="section-title">
				<h2>How it works</h2>
			</div>
			<div class="row">
				<div class="col-md-4">
					<div class="how-item">
						<div class="hi-icon">
							<img src="img/icons/brain.png" alt="">
						</div>
						<h4>Create an account</h4>
						<p>Lorem ipsum dolor sit amet, consectetur adipi-scing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum sus-pendisse ultrices gravida. </p>
					</div>
				</div>
				<div class="col-md-4">
					<div class="how-item">
						<div class="hi-icon">
							<img src="img/icons/pointer.png" alt="">
						</div>
						<h4>Choose a plan</h4>
						<p>Donec in sodales dui, a blandit nunc. Pellen-tesque id eros venenatis, sollicitudin neque sodales, vehicula nibh. Nam massa odio, portti-tor vitae efficitur non. </p>
					</div>
				</div>
				<div class="col-md-4">
					<div class="how-item">
						<div class="hi-icon">
							<img src="img/icons/smartphone.png" alt="">
						</div>
						<h4>Download Music</h4>
						<p>Ablandit nunc. Pellentesque id eros venenatis, sollicitudin neque sodales, vehicula nibh. Nam massa odio, porttitor vitae efficitur non, ultric-ies volutpat tellus. </p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- How section end -->

	<!-- Concept section -->
	<section class="concept-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="section-title">
						<h2>Our Concept & artists</h2>
					</div>
				</div>
				<div class="col-lg-6">
					<p>Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-3 col-sm-6">
					<div class="concept-item">
						<img src="img/concept/1.jpg" alt="">
						<h5>Soul Music</h5>
					</div>
				</div>
				<div class="col-lg-3 col-sm-6">
					<div class="concept-item">
						<img src="img/concept/2.jpg" alt="">
						<h5>Live Concerts</h5>
					</div>
				</div>
				<div class="col-lg-3 col-sm-6">
					<div class="concept-item">
						<img src="img/concept/3.jpg" alt="">
						<h5>Dj Sets</h5>
					</div>
				</div>
				<div class="col-lg-3 col-sm-6">
					<div class="concept-item">
						<img src="img/concept/4.jpg" alt="">
						<h5>Live Streems</h5>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Concept section end -->


@endsection
