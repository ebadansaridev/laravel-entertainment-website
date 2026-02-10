	<!-- Header section -->
	<header class="header-section clearfix">
		<a href="{{ url('/') }}" class="site-logo">
			<img src="{{ asset('assets/img/logo.png') }}" alt="">
		</a>
		
		<ul class="main-menu">
    <li><a href="{{ url('/') }}">Home</a></li>
    <li><a href="{{ url('/user/musics') }}">Music</a></li>
    <li><a href="{{ url('/user/videos') }}">Videos</a></li>
	@auth
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button class="btn btn-sm btn-danger ms-4 ">Logout ({{ auth()->user()->name }})</button>
    </form>
	@else
    <li><a href="{{ route('login.form') }}">Login</a></li>
    <li><a href="{{ route('register.form') }}">Register</a></li>
	@endauth


</ul>

	</header>
	<!-- Header section end -->