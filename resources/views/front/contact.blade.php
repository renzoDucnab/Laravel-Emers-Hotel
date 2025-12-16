@extends('layouts.front')

@section('content')
<div class="hero-wrap" style="background-image: url('{{ asset('assets/front/images/bg_3.jpg') }}');">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text d-flex align-itemd-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center d-flex align-items-end justify-content-center">
                <div class="text">
                    <p class="breadcrumbs mb-2"><span class="mr-2"><a href="{{ url('/') }}">Home</a></span> <span>Contact Us</span></p>
                    <h1 class="mb-4 bread">Contact Us</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section contact-section bg-light">
    <div class="container">
        <div class="row d-flex mb-5 contact-info">
            <div class="col-md-12 mb-4">
                <h2 class="h3">Contact Information</h2>
                <p>Contact us for any queries and help regarding our hotel and system.</p>
            </div>
            <div class="w-100"></div>
            <div class="col-md-4 d-flex">
                <div class="info rounded bg-white p-3">
                    <p><span>Address:</span> {{ config('app.address') }}</p>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="info rounded bg-white p-3">
                    <p><span>Phone:</span> <a href="tel:{{ config('app.phone_number') }}">{{ config('app.phone_number') }}</a></p>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="info rounded bg-white p-3">
                    <p><span>Email:</span> <a href="mailto:{{ config('app.email') }}">{{ config('app.email') }}</a></p>
                </div>
            </div>
        </div>
        <div class="row block-9">
            <div class="col-md-6 order-md-last d-flex">


                <form action="{{ route('contact.submit') }}" method="POST" class="bg-white p-5 contact-form">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" cols="30" rows="7" class="form-control" placeholder="Message" required></textarea>
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Send Message" class="btn btn-primary py-3 px-5">
                    </div>
                </form>

            </div>

            <div class="col-md-6 d-flex">



                <div class="mapouter">
                    <div class="gmap_canvas"><iframe width="600" height="600" id="gmap_canvas" src="https://maps.google.com/maps?q=tuguegarao%20city%20&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe><br>
                        <style>
                            .mapouter {
                                position: relative;
                                text-align: right;
                                height: 100%;
                                width: 600px;
                            }
                        </style>
                        <style>
                            .gmap_canvas {
                                overflow: hidden;
                                background: none !important;
                                height: 100%;
                                width: 600px;
                            }
                        </style>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')

@if(session('success'))
<script>
    const title_msg = "Mail Sent!";
    const body_msg = "{{ session('success') }}";

    Swal.fire({
        icon: 'success',
        title: title_msg,
        text: body_msg,
        position: 'center',
        timer: 3000,
        showConfirmButton: false,
        toast: true
    });
</script>
@endif
@endpush