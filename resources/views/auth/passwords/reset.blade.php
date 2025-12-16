@extends('layouts.front')

@section('content')
<section class="bg-primary py-3 py-md-5 py-xl-8">
    <div class="container">
        <div class="row gy-4 align-items-center">
            <div class="col-12 col-md-6 col-xl-7">
                <div class="d-flex justify-content-center text-bg-primary">
                    <div class="col-12 col-xl-9">
                        <h1 class="fw-bold">EmersHotel</h1>
                        <!-- <img class="img-fluid rounded mb-4" loading="lazy" src="./assets/img/bsb-logo-light.svg" width="245" height="80" alt="BootstrapBrain Logo"> -->
                        <hr class="border-primary-subtle mb-4">
                        <h2 class="h1 mb-4">Join Us Today</h2>
                        <p class="lead mb-5">We're thrilled to have you here. Get ready to be part of our community. Our team is dedicated to ensuring your registration process is smooth and your experience with us is exceptional.</p>
                        <div class="text-endx">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-grip-horizontal" viewBox="0 0 16 16">
                                <path d="M2 8a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm3 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm3 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm3 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm3 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-5">
                <div class="card border-0 rounded-4">
                    <div class="card-body p-3 p-md-4 p-xl-5">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-4">
                                    <h3>{{ __('Reset Password') }}</h3>
                                    <p>Create a new password and regain access to your account.</p>
                                </div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('password.request') }}">
                            @csrf

                            <input type="hidden" name="token" value="{{ $token }}">

                            <div class="row gy-3 overflow-hidden">

                                <div class="col-12">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control  {{ $errors->has('email') ? ' error' : '' }}" name="email" id="email" placeholder="name@example.com"  value="{{ $email ?? old('email') }}" autofocus>
                                        <label for="email" class="form-label">Email</label>

                                        @if ($errors->has('email'))
                                        <strong><label id="email-error" class="error" for="email">{{ $errors->first('email') }}</label></strong>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control  {{ $errors->has('password') ? ' error' : '' }}" name="password" id="password" value="" placeholder="Password">
                                        <label for="password" class="form-label">Password</label>

                                        @if ($errors->has('password'))
                                        <strong><label id="password-error" class="error" for="password">{{ $errors->first('password') }}</label></strong>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control  {{ $errors->has('password_confirmation') ? ' invalid' : '' }}" name="password_confirmation" id="password_confirmation" value="" placeholder="Confirm Password">
                                        <label for="password_confirmation" class="form-label">Confirm Password</label>

                                        @if ($errors->has('password_confirmation'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('password_confirmation') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="d-grid">
                                        <button class="btn btn-primary btn-lg" type="submit"> {{ __('Reset Password') }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection