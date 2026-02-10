<!-- Footer section -->
<footer class="footer-section">
	<div class="container">
		<div class="row justify-content-between align-items-center">
			<div class="col-lg-6 order-lg-2">
				<div class="row">
					<div class="col-12">
						<div class="footer-widget">
							<h2>Navigation</h2>
							<ul>
								<li><a href="{{ url('/') }}">Home</a></li>
								<li><a href="{{ url('/user/musics') }}">Music</a></li>
								<li><a href="{{ url('/user/videos') }}">Videos</a></li>
								
								@auth
									<li>
										<form action="{{ route('logout') }}" method="POST">
											@csrf
											<button type="submit" style="background:none;border:none;padding:0;color:#fff;cursor:pointer;">
												Logout ({{ auth()->user()->name }})
											</button>
										</form>
									</li>
								@else
									<li><a href="{{ route('login.form') }}">Login</a></li>
									<li><a href="{{ route('register.form') }}">Register</a></li>
								@endauth
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div class="col-lg-6 order-lg-1 text-center">
				<img src="{{ asset('assets/img/logo.png') }}" alt="Logo" style="max-width: 180px;">
			</div>
		</div>
	</div>
</footer>
<!-- Footer section end -->
