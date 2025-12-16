	<!-- loader -->
	<div id="ftco-loader" class="show fullscreen {{ Request::is('login') || Request::is('register') ||  Route::is('password.request') || Route::is('password.reset')  ? 'd-none' : ''}}"><svg class="circular" width="48px" height="48px">
			<circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
			<circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" />
		</svg></div>