@extends('layouts.front')

@section('content')

<div class="hero-wrap" style="background-image: url('{{ asset('assets/front/images/bg_3.jpg') }}');">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text d-flex align-itemd-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center d-flex align-items-end justify-content-center">
                <div class="text">
                    <p class="breadcrumbs mb-2"><span class="mr-2"><a href="{{ url('/') }}">Home</a></span> <span>About Us</span></p>
                    <h1 class="mb-4 bread">About EmersHotel Hotel</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <span class="subheading">Welcome to {{ config('app.name') }}</span>
                <h2 class="mb-4">You'll Never Want To Leave</h2>
            </div>
        </div>
        <div class="row d-flex">
            <div class="col-md pr-md-1 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services py-4 d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon d-flex align-items-center justify-content-center">
                            <span class="flaticon-reception-bell"></span>
                        </div>
                    </div>
                    <div class="media-body">
                        <h3 class="heading mb-3">Friendly Service</h3>
                    </div>
                </div>
            </div>
            <div class="col-md px-md-1 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services active py-4 d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon d-flex align-items-center justify-content-center">
                            <span class="flaticon-serving-dish"></span>
                        </div>
                    </div>
                    <div class="media-body">
                        <h3 class="heading mb-3">Get Breakfast</h3>
                    </div>
                </div>
            </div>

            <div class="col-md pl-md-1 d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services py-4 d-block text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon d-flex align-items-center justify-content-center">
                            <span class="ion-ios-bed"></span>
                        </div>
                    </div>
                    <div class="media-body">
                        <h3 class="heading mb-3">Cozy Rooms</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@if($page)
<section class="ftco-section ftco-wrap-about ftco-no-pt ftco-no-pb">
    <div class="container">
        <div class="row no-gutters">
            <div class="col-md-7 order-md-last d-flex">
                <div class="img img-1 mr-md-2 ftco-animate" style="background-image: url('{{ asset('assets/front/images/about-1.jpg') }}');"></div>
                <div class="img img-2 ml-md-2 ftco-animate" style="background-image: url('{{ asset('assets/front/images/about-2.jpg') }}');"></div>
            </div>
            <div class="col-md-5 wrap-about pb-md-3 ftco-animate pr-md-5 pb-md-5 pt-md-4">
                <div class="heading-section mb-4 my-5 my-md-0">
                    <span class="subheading">{{ $page->title }}</span>
                    <h2 class="mb-4">EmersHotel the Most Recommended Hotel in Tuguegarao</h2>
                </div>
                <p>{{ $page->description }}</p>
                <p><a href="{{ url('/room_type') }}" class="btn btn-secondary rounded">Reserve Your Room Now</a></p>
            </div>
        </div>
    </div>
</section>
@else
    <p>Page not found.</p>
@endif

<section class="testimony-section">
    <div class="container">
        <div class="row no-gutters ftco-animate justify-content-center">
            <div class="col-md-5 d-flex">
                <div class="testimony-img aside-stretch-2" style="background-image: url('{{ asset('assets/front/images/testimony-img.jpg') }}');"></div>
            </div>
            <div class="col-md-7 py-5 pl-md-5">
                <div class="py-md-5">
                    <div class="heading-section ftco-animate mb-4">
                        <span class="subheading">Testimony</span>
                        <h2 class="mb-0">Happy Customer</h2>
                    </div>
                    <div class="carousel-testimony owl-carousel ftco-animate">
                        @forelse($reviews as $review)
                        <div class="item">
                            <div class="testimony-wrap pb-4">
                                <div class="text">
                                    <p class="mb-4">{{ $review->review }}</p>
                                </div>
                                <div class="d-flex">
                                <div class="user-img" style="background-image: url('{{ asset($review->avatar ? 'storage/avatars/' . $review->avatar : 'storage/avatars/noavatar.webp') }}');">
                                    </div>
                                    <div class="pos ml-3">
                                        <p class="name">{{ $review->first_name.' '.$review->last_name }}</p>
                                        <span class="position">EmersHotel Client</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p>No testimony found.</p>
                        @endforelse
                 
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection