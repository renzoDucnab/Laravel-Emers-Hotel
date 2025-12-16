@extends('layouts.front')

@section('content')

<div class="hero">
    <section class="home-slider owl-carousel">


        @forelse($slider_images as $image)


        <div class="slider-item" style="background-image: url('{{ asset('storage/slider/' . $image->name) }}');">
            <div class="overlay"></div>
            <div class="container">
                <div class="row no-gutters slider-text align-items-center justify-content-end">
                    <div class="col-md-6 ftco-animate">
                        <div class="text">
                            <h2>{{ $image->small_title }}</h2>
                            <h1 class="mb-3">{{ $image->big_title }}</h1>
                            <p>{{ $image->description }}</p>
                            <a href="{{ $image->link }}" class="btn btn-light">{{ $image->link_text }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @empty

        <div class="slider-item" style="background-image: url('{{ asset('assets/front/images/bg_1.jpg') }}');">
            <div class="overlay"></div>
            <div class="container">
                <div class="row no-gutters slider-text align-items-center justify-content-end">
                    <div class="col-md-6 ftco-animate">
                        <div class="text">
                            <h2>Here's our small slogan.</h2>
                            <h1 class="mb-3">This is our big Tagline!</h1>
                            <p>Mauris non placerat nulla. Sed vestibulum quam mauris, et malesuada tortor venenatis at.Aenean euismod sem porta est consectetur posuere. Praesent nisi velit, porttitor ut imperdiet a, pellentesque id mi.</p>
                            <a href="#" class="btn btn-light">Booking</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @endforelse
    </section>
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

<!-- <section class="ftco-section ftco-wrap-about ftco-no-pt ftco-no-pb">
    <div class="container">
        <div class="row no-gutters">
            <div class="col-md-7 order-md-last d-flex">
                <div class="img img-1 mr-md-2 ftco-animate" style="background-image: url({{asset('assets/front/images/about-1.jpg') }});">
                </div>
                <div class="img img-2 ml-md-2 ftco-animate" style="background-image: url({{asset('assets/front/images/about-2.jpg') }});">
                </div>
            </div>
            <div class="col-md-5 wrap-about pb-md-3 ftco-animate pr-md-5 pb-md-5 pt-md-4">
                <div class="heading-section mb-4 my-5 my-md-0">
                    <span class="subheading">About Harbor Lights Hotel</span>
                    <h2 class="mb-4">Harbor Lights Hotel the Most Recommended Hotel All Over the World</h2>
                </div>
                <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there
                    live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics,
                    a large language ocean.</p>
                <p><a href="#" class="btn btn-secondary rounded">Reserve Your Room Now</a></p>
            </div>
        </div>
    </div>
</section> -->

<!-- <section class="testimony-section">
    <div class="container">
        <div class="row no-gutters ftco-animate justify-content-center">
            <div class="col-md-5 d-flex">
                <div class="testimony-img aside-stretch-2" style="background-image: url({{asset('assets/front/images/testimony-img.jpg') }});">
                </div>
            </div>
            <div class="col-md-7 py-5 pl-md-5">
                <div class="py-md-5">
                    <div class="heading-section ftco-animate mb-4">
                        <span class="subheading">Testimony</span>
                        <h2 class="mb-0">Happy Customer</h2>
                    </div>
                    <div class="carousel-testimony owl-carousel ftco-animate">
                        <div class="item">
                            <div class="testimony-wrap pb-4">
                                <div class="text">
                                    <p class="mb-4">A small river named Duden flows by their place and supplies it
                                        with the necessary regelialia. It is a paradisematic country, in which
                                        roasted parts of sentences fly into your mouth.</p>
                                </div>
                                <div class="d-flex">
                                    <div class="user-img" style="background-image: url({{asset('assets/front/images/person_1.jpg') }})">
                                    </div>
                                    <div class="pos ml-3">
                                        <p class="name">Gerald Hodson</p>
                                        <span class="position">Businessman</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap pb-4">
                                <div class="text">
                                    <p class="mb-4">A small river named Duden flows by their place and supplies it
                                        with the necessary regelialia. It is a paradisematic country, in which
                                        roasted parts of sentences fly into your mouth.</p>
                                </div>
                                <div class="d-flex">
                                    <div class="user-img" style="background-image: url({{asset('assets/front/images/person_2.jpg') }})">
                                    </div>
                                    <div class="pos ml-3">
                                        <p class="name">Gerald Hodson</p>
                                        <span class="position">Businessman</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap pb-4">
                                <div class="text">
                                    <p class="mb-4">A small river named Duden flows by their place and supplies it
                                        with the necessary regelialia. It is a paradisematic country, in which
                                        roasted parts of sentences fly into your mouth.</p>
                                </div>
                                <div class="d-flex">
                                    <div class="user-img" style="background-image: url({{asset('assets/front/images/person_3.jpg') }})">
                                    </div>
                                    <div class="pos ml-3">
                                        <p class="name">Gerald Hodson</p>
                                        <span class="position">Businessman</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap pb-4">
                                <div class="text">
                                    <p class="mb-4">A small river named Duden flows by their place and supplies it
                                        with the necessary regelialia. It is a paradisematic country, in which
                                        roasted parts of sentences fly into your mouth.</p>
                                </div>
                                <div class="d-flex">
                                    <div class="user-img" style="background-image: url({{asset('assets/front/images/person_4.jpg') }})">
                                    </div>
                                    <div class="pos ml-3">
                                        <p class="name">Gerald Hodson</p>
                                        <span class="position">Businessman</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->

<section class="ftco-section ftco-no-pb ftco-room">
    @if(count($room_types) > 0)
    <div class="container-fluid px-0">
        <div class="row no-gutters justify-content-center mb-5 pb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <span class="subheading">{{ config('app.name') }} Rooms</span>
                <h2 class="mb-4">The Most Recommended Hotel</h2>
            </div>
        </div>
        <div class="row no-gutters">
            @foreach($room_types as $room_type)
            <div class="col-lg-6">
                <div class="room-wrap d-md-flex ftco-animate">
                    @if($loop->iteration % 2 != 0)
                    {{-- First layout: Image on the left --}}
                    <a href="#" class="img" style="background-image: url('/storage/room_types/{{ $room_type->images->first()->name }}');"></a>
                    <div class="half left-arrow d-flex align-items-center">
                        <div class="text p-4 text-center">
                            <p class="star mb-0 text-muted">
                                @if($room_type->getAggregatedRating() > 0)
                                <i class="ion-ios-star"></i>
                                @endif
                                @if($room_type->getAggregatedRating() > 1)
                                <i class="ion-ios-star"></i>
                                @endif
                                @if($room_type->getAggregatedRating() > 2)
                                <i class="ion-ios-star"></i>
                                @endif
                                @if($room_type->getAggregatedRating() > 3)
                                <i class="ion-ios-star"></i>
                                @endif
                                @if($room_type->getAggregatedRating() > 4)
                                <i class="ion-ios-star"></i>
                                @endif
                            </p>
                            <p class="text-muted">
                                @if($room_type->getAggregatedRating() == 0)
                                No Ratings Yet
                                @elseif($room_type->getAggregatedRating() <= 2) 
                                Below Average @elseif($room_type->getAggregatedRating() <= 3) 
                                Satisfactory @elseif($room_type->getAggregatedRating() <= 4) 
                                Good @elseif($room_type->getAggregatedRating() <= 5) 
                                Excellent 
                                @endif 
                                {{$room_type->getAggregatedRating()}} / 5 
                            </p>
                            @if($room_type->cost_per_day !== $room_type->discountedPrice)
                            <p class="mb-0">
                                <span class="price mr-1">{{ config('app.currency') . number_format($room_type->cost_per_day, 2) }}</span>
                                <span class="per">per day | <b>Original Price</b></span>
                            </p>
                            @endif
                            <p class="mb-0">
                                <span class="price mr-1">{{ config('app.currency') . number_format($room_type->discountedPrice, 2) }}</span>
                                <span class="per">per day | <b>Discount Price</b></span>
                            </p>
                            <h3 class="mb-3">
                                <a href="{{ url('/room_type/' . $room_type->id) }}">{{ $room_type->name }}</a>
                            </h3>
                            <p class="pt-1">
                                <a href="{{ url('/room_type/' . $room_type->id) }}#navigateroom_details" class="btn-custom px-3 py-2 rounded">View Details
                                    <span class="icon-long-arrow-right"></span>
                                </a>
                            </p>
                        </div>
                    </div>
                    @else
                    {{-- Second layout: Image on the right --}}
                    <a href="#" class="img" style="background-image: url('/storage/room_types/{{ $room_type->images->first()->name }}');"></a>
                    <div class="half left-arrow d-flex align-items-center">
                        <div class="text p-4 text-center">
                            <p class="star mb-0 text-muted">
                                @if($room_type->getAggregatedRating() > 0)
                                <i class="ion-ios-star"></i>
                                @endif
                                @if($room_type->getAggregatedRating() > 1)
                                <i class="ion-ios-star"></i>
                                @endif
                                @if($room_type->getAggregatedRating() > 2)
                                <i class="ion-ios-star"></i>
                                @endif
                                @if($room_type->getAggregatedRating() > 3)
                                <i class="ion-ios-star"></i>
                                @endif
                                @if($room_type->getAggregatedRating() > 4)
                                <i class="ion-ios-star"></i>
                                @endif
                            </p>
                            <p class="text-muted">
                                @if($room_type->getAggregatedRating() == 0)
                                No Ratings Yet
                                @elseif($room_type->getAggregatedRating() <= 2) 
                                Below Average @elseif($room_type->getAggregatedRating() <= 3) 
                                Satisfactory @elseif($room_type->getAggregatedRating() <= 4) 
                                Good @elseif($room_type->getAggregatedRating() <= 5) 
                                Excellent 
                                @endif 
                                {{$room_type->getAggregatedRating()}} / 5 
                            </p>
                            @if($room_type->cost_per_day !== $room_type->discountedPrice)
                            <p class="mb-0">
                                <span class="price mr-1">{{ config('app.currency') . number_format($room_type->cost_per_day, 2) }}</span>
                                <span class="per">per day | <b>Original Price</b></span>
                            </p>
                            @endif
                            <p class="mb-0">
                                <span class="price mr-1">{{ config('app.currency') . number_format($room_type->discountedPrice, 2) }}</span>
                                <span class="per">per day | <b>Discount Price</b></span>
                            </p>
                            <h3 class="mb-3">
                                <a href="{{ url('/room_type/' . $room_type->id) }}">{{ $room_type->name }}</a>
                            </h3>
                            <p class="pt-1">
                                <a href="{{ url('/room_type/' . $room_type->id) }}#navigateroom_details" class="btn-custom px-3 py-2 rounded">View Details
                                    <span class="icon-long-arrow-right"></span>
                                </a>
                            </p>
                        </div>
                    </div>

                    @endif
                </div>
            </div>
            @endforeach

        </div>
    </div>
    @endif
</section>

<section class="ftco-section ftco-menu bg-light">
    <div class="container-fluid px-md-4">
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <span class="subheading">Restaurant</span>
                <h2>Restaurant</h2>
            </div>
        </div>
        <div class="row">

            @foreach($foods as $food)
            <div class="col-lg-6 col-xl-4 d-flex">
                <div class="pricing-entry rounded d-flex ftco-animate">
                    <div class="img" style="background-image: url({{'/storage/foods/'.$food->image }});"></div>
                    <div class="desc p-4">
                        <div class="d-md-flex text align-items-start">
                            <h3><span>{{ $food->name }}</span></h3>
                            <span class="price">{{ $food->price }}</span>
                        </div>
                        <div class="d-block">
                            <p>{{ $food->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @endforeach

            <div class="col-md-12 text-center ftco-animate">
                <p><a href="{{ url('/food') }}" class="btn btn-primary rounded">View All Menu</a></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    @if(count($events) > 0)
    <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <span class="subheading">Events</span>
                <h2>Emer's Hotel Events</h2>
            </div>
        </div>
        <div class="row d-flex">
            @foreach($events as $event)
            <div class="col-md-4 d-flex ftco-animate">
                <div class="blog-entry align-self-stretch">
                    <a href="blog-single.html" class="block-20 rounded" style="background-image: url('{{'/storage/events/'.$event->image}}');">
                    </a>
                    <div class="text mt-3 text-center">
                        <div class="meta mb-2">
                            <div>Date: <a href="#">{{ $event->date }}</a></div>
                        </div>
                        <h3 class="heading">{{ $event->name }}</h3>
                        <p>{{ $event->description }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</section>

<section class="instagram">
    <div class="container-fluid">
        <div class="row no-gutters justify-content-center pb-5">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <span class="subheading">Photo Gallery</span>
                <h2><span>Photos</span></h2>
            </div>
        </div>
        <div class="row no-gutters">

            @foreach($room_types as $room_type)
            <div class="col-sm-12 col-md ftco-animate">
                <a href="{{'/storage/room_types/'.$room_type->images->last()->name}}" class="insta-img image-popup" style="background-image: url('{{'/storage/room_types/'.$room_type->images->last()->name}}');">
                    <div class="icon d-flex justify-content-center">
                        <span class="icon-instagram align-self-center"></span>
                    </div>
                </a>
            </div>
            @endforeach

            @foreach($events as $event)
            <div class="col-sm-12 col-md ftco-animate">
                <a href="{{ '/storage/events/'.$event->image }}" class="insta-img image-popup" style="background-image: url('{{ '/storage/events/'.$event->image }}');">
                    <div class="icon d-flex justify-content-center">
                        <span class="icon-instagram align-self-center"></span>
                    </div>
                </a>
            </div>
            @endforeach


        </div>
    </div>
</section>
@endsection