<footer  class="ftco-footer ftco-section img {{ Request::is('login') || Request::is('register') || Route::is('password.request') || Route::is('password.reset')  ? 'd-none' : ''}}" style="background-image: url('{{ asset('assets/front/images/bg_4.jpg') }}');">

    <div class="overlay"></div>
    <div class="container">
        <div class="row mb-5">
            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">EmersHotel</h2>
                    <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia,
                        there live the blind texts.</p>
             
                </div>
            </div>
            <div class="col-md">
                <div class="ftco-footer-widget mb-4 ml-md-5">
                    <h2 class="ftco-heading-2">Useful Links</h2>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('/room_type') }}#navigateroom" class="py-2 d-block">Rooms</a></li>
                        <li><a href="{{ url('/food') }}" class="py-2 d-block">Restaurant</a></li>
                        <li><a href="{{ url('/event') }}" class="py-2 d-block">Events</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Privacy</h2>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('/about') }}" class="py-2 d-block">About Us</a></li>
                        <li><a href="{{ url('/contact') }}" class="py-2 d-block">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Have a Questions?</h2>
                    <div class="block-23 mb-3">
                        <ul>
                            <li><span class="icon icon-map-marker"></span><span class="text">{{ config('app.address') }}</span></li>
                            <li><a href="#"><span class="icon icon-phone"></span><span class="text">{{ config('app.phone_number') }}</span></a></li>
                            <li><a href="#"><span class="icon icon-envelope"></span><span class="text">{{ config('app.email') }}</span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">

                <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    Copyright &copy;
                    <script>
                        document.write(new Date().getFullYear());
                    </script> All rights reserved 
                </p>
            </div>
        </div>
    </div>
</footer>