@extends('layouts.front')

@section('content')


<div class="hero-wrap" style="background-image: url({{ asset('assets/front/images/bg_3.jpg') }});">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text d-flex align-itemd-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center d-flex align-items-end justify-content-center">
                <div class="text">
                    <p class="breadcrumbs mb-2"><span class="mr-2"><a href="{{ url('/') }}">Home</a></span> <span>Rooms</span></p>
                    <h1 class="mb-4 bread">Room Type</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section ftco-no-pb ftco-room" id="navigateroom">
    <div class="container-fluid px-0">
        <div class="row no-gutters">
            @if(count($room_types) > 0)
            <div class="container-fluid px-0">
                <div class="row no-gutters justify-content-center mb-5 pb-3">
                    <div class="col-md-7 heading-section text-center ftco-animate">
                        <span class="subheading">{{ config('app.name') }} Rooms</span>
                        <h2 class="mb-4">The Most Recommended Hotel</h2>
                    </div>
                </div>
                <div class="row no-gutters">
                    @forelse($room_types as $room_type)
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
                                                            <a href="{{url('/room_type/'.$room_type->id)}}" class="btn-custom px-3 py-2 rounded">Book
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
                                        @elseif($room_type->getAggregatedRating() <= 2) Below Average @elseif($room_type->getAggregatedRating() <= 3) Satisfactory @elseif($room_type->getAggregatedRating() <= 4) Good @elseif($room_type->getAggregatedRating() <= 5) Excellent @endif {{$room_type->getAggregatedRating()}} / 5 </p>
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
                                                            <a href="{{url('/room_type/'.$room_type->id)}}" class="btn-custom px-3 py-2 rounded">Book
                                                                <span class="icon-long-arrow-right"></span>
                                                            </a>
                                                        </p>
                                </div>
                            </div>

                            @endif
                        </div>
                    </div>
                    @empty
                    No data Found
                    @endforelse
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function() {
        $('#bookmark_button').click(function() {
            if (window.sidebar && window.sidebar.addPanel) { // Mozilla Firefox Bookmark
                window.sidebar.addPanel(document.title, window.location.href, '');
            } else if (window.external && ('AddFavorite' in window.external)) { // IE Favorite
                window.external.AddFavorite(location.href, document.title);
            } else if (window.opera && window.print) { // Opera Hotlist
                this.title = document.title;
                return true;
            } else { // webkit - safari/chrome
                alert('Press ' + (navigator.userAgent.toLowerCase().indexOf('mac') != -1 ? 'Command/Cmd' : 'CTRL') + ' + D to bookmark this page.');
            }
        });
    });
</script>
@endpush