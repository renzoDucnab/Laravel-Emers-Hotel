@extends('layouts.front')

@section('content')
<div class="hero-wrap" style="background-image: url({{ asset('assets/front/images/bg_3.jpg') }});">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text d-flex align-itemd-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center d-flex align-items-end justify-content-center">
                <div class="text">
                    <p class="breadcrumbs mb-2"><span class="mr-2"><a href="{{ url('/') }}">Home</a></span> <span>Resto</span></p>
                    <h1 class="mb-4 bread">Restaurant</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="single-slider-resto mb-4 mb-md-0 owl-carousel">
                    <div class="item">
                        <div class="resto-img rounded" style="background-image: url('{{ asset('assets/front/images/room-4.jpg') }}');"></div>
                    </div>
                    <div class="item">
                        <div class="resto-img rounded" style="background-image: url('{{ asset('assets/front/images/room-5.jpg') }}');"></div>
                    </div>
                    <div class="item">
                        <div class="resto-img rounded" style="background-image: url('{{ asset('assets/front/images/room-6.jpg') }}');"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 pl-md-5">
                <div class="heading-section mb-4 my-5 my-md-0">
                    <span class="subheading">About EmersHotel</span>
                    <h2 class="mb-4">EmersHotel Hotel Restaurants</h2>
                </div>
                <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
                <p>A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p>
                
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-menu bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <span class="subheading">EmersHotel Resto Menu</span>
                <h2>Our Specialties</h2>
            </div>
        </div>


        @if(count($foods) > 0)
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="pills-appetizer-tab" data-toggle="pill" href="#pills-appetizer" role="tab" aria-controls="pills-appetizer" aria-selected="true">Appetizers</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="pills-soup-tab" data-toggle="pill" href="#pills-soup" role="tab" aria-controls="pills-soup" aria-selected="false">Soup</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="pills-salad-tab" data-toggle="pill" href="#pills-salad" role="tab" aria-controls="pills-salad" aria-selected="false">Salad</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" id="pills-main-tab" data-toggle="pill" href="#pills-main" role="tab" aria-controls="pills-main" aria-selected="false">Main Course</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" id="pills-desert-tab" data-toggle="pill" href="#pills-desert" role="tab" aria-controls="pills-desert" aria-selected="false">Desert</a>
            </li>
        </ul>
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-appetizer" role="tabpanel" aria-labelledby="pills-appetizer-tab">

                <div class="row">

                    @foreach($foods as $food)
                    @continue($food->type !== "Appetizer")

                    <div class="col-lg-6 col-xl-6 d-flex">
                        <div class="pricing-entry rounded d-flex ftco-animate">
                            <div class="img" style="background-image: url('{{ ('storage/foods/'.$food->image) }}');"></div>
                            <div class="desc p-4">
                                <div class="d-md-flex text align-items-start">
                                    <h3><span>{{ $food->name }}</span></h3>
                                    <span class="price">₱{{ $food->price }}</span>
                                </div>
                                <div class="d-block">
                                    <p>{{ $food->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endforeach

                </div>

            </div>
            <div class="tab-pane fade" id="pills-soup" role="tabpanel" aria-labelledby="pills-soup-tab">

                <div class="row">

                    @foreach($foods as $food)
                    @continue($food->type !== "Soup")

                    <div class="col-lg-6 col-xl-6 d-flex">
                        <div class="pricing-entry rounded d-flex ftco-animate">
                            <div class="img" style="background-image: url('{{ ('storage/foods/'.$food->image) }}');"></div>
                            <div class="desc p-4">
                                <div class="d-md-flex text align-items-start">
                                    <h3><span>{{ $food->name }}</span></h3>
                                    <span class="price">₱{{ $food->price }}</span>
                                </div>
                                <div class="d-block">
                                    <p>{{ $food->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endforeach

                </div>

            </div>
            <div class="tab-pane fade" id="pills-salad" role="tabpanel" aria-labelledby="pills-salad-tab">

                <div class="row">

                    @foreach($foods as $food)
                    @continue($food->type !== "Salad")

                    <div class="col-lg-6 col-xl-6 d-flex">
                        <div class="pricing-entry rounded d-flex ftco-animate">
                            <div class="img" style="background-image: url('{{ ('storage/foods/'.$food->image) }}');"></div>
                            <div class="desc p-4">
                                <div class="d-md-flex text align-items-start">
                                    <h3><span>{{ $food->name }}</span></h3>
                                    <span class="price">₱{{ $food->price }}</span>
                                </div>
                                <div class="d-block">
                                    <p>{{ $food->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endforeach

                </div>

            </div>

            <div class="tab-pane fade" id="pills-main" role="tabpanel" aria-labelledby="pills-main-tab">

                <div class="row">

                    @foreach($foods as $food)
                    @continue($food->type !== "Main Course")

                    <div class="col-lg-6 col-xl-6 d-flex">
                        <div class="pricing-entry rounded d-flex ftco-animate">
                            <div class="img" style="background-image: url('{{ ('storage/foods/'.$food->image) }}');"></div>
                            <div class="desc p-4">
                                <div class="d-md-flex text align-items-start">
                                    <h3><span>{{ $food->name }}</span></h3>
                                    <span class="price">₱{{ $food->price }}</span>
                                </div>
                                <div class="d-block">
                                    <p>{{ $food->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endforeach

                </div>
            </div>


            <div class="tab-pane fade" id="pills-desert" role="tabpanel" aria-labelledby="pills-desert-tab">
                <div class="row">

                    @foreach($foods as $food)
                    @continue($food->type !== "Dessert")

                    <div class="col-lg-6 col-xl-6 d-flex">
                        <div class="pricing-entry rounded d-flex ftco-animate">
                            <div class="img" style="background-image: url('{{ ('storage/foods/'.$food->image) }}');"></div>
                            <div class="desc p-4">
                                <div class="d-md-flex text align-items-start">
                                    <h3><span>{{ $food->name }}</span></h3>
                                    <span class="price">₱{{ $food->price }}</span>
                                </div>
                                <div class="d-block">
                                    <p>{{ $food->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endforeach

                </div>
            </div>
        </div>
        @else
        No Foods Available
        @endif

    </div>
</section>
@endsection


@push('scripts')
<script>
    $('#tabs-nav li:first-child').addClass('active');
    $('.tab-content').hide();
    $('.tab-content:first').show();

    // Click function
    $('#tabs-nav li').click(function() {
        $('#tabs-nav li').removeClass('active');
        $(this).addClass('active');
        $('.tab-content').hide();

        var activeTab = $(this).find('a').attr('href');
        $(activeTab).fadeIn();
        return false;
    });
</script>
@endpush