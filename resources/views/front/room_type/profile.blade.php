@extends('layouts.front')

@section('content')


<div class="hero-wrap" style="background-image: url({{ asset('assets/front/images/bg_3.jpg') }});">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text d-flex align-itemd-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center d-flex align-items-end justify-content-center">
                <div class="text">
                    <h1 class="mb-4 bread">Room Details</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section" id="navigateroom_details">
    <div class="container">
        <div class="row">


            <div class="col-md-12 mb-5 p-0">
                <div class="inn-com-form">
                    {!! Form::open(['url' => 'room_type/'.$room_type->id.'/book', 'class' => 'col s12']) !!}
                    {{ Form::hidden('_method', 'POST') }}
                    @csrf

                    @if ($errors->any())
                    <div class="row">
                        <div class="col-md-12 alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif
                    <div class="row">
                        <div class="col s12 avail-title">
                            <h4>Check Availability</h4>
                            <p>The final price is calculated by giving {{$room_type->discount_percentage}}% discount, adding {{config('app.service_charge_percentage')}}% service charge and adding {{config('app.vat_percentage')}}% VAT in the room's original price.</p>
                        </div>
                    </div>
                    <input name="booking_validation" type="hidden" value="0">

                    <div class="row">
                        <div class="input-field col s12 m4 l2">
                            <input type="text" style="color: black;font-size:15px;" value="{{config('app.currency').$room_type->finalPrice }}" class="form-btn form-control" disabled>
                        </div>
                        <div class="input-field col s12 m4 l2">
                            <select name="number_of_adult" class="browser-default form-control" style="font-size:15px;">
                                <option value="" disabled selected>No of adults</option>
                                @for($i = 1; $i <=  $room_type->max_adult; $i++ )
                                    <option value="{{ $i }}" @if (old('number_of_adult')==$i) selected="selected" @endif>{{ $i }}</option>
                                    @endfor
                            </select>
                        </div>
                        <div class="input-field col s12 m4 l2">
                            <select name="number_of_child" class="browser-default form-control" style="font-size:15px;">
                                <option value="" disabled selected>No of children</option>
                                @for($i = 0; $i <=  $room_type->max_child; $i++ )
                                    <option value="{{ $i }}" @if (old('number_of_child')==$i && old('number_of_child') !=0) selected="selected" @endif>{{ $i }}</option>
                                    @endfor
                            </select>
                        </div>
                        <div class="input-field col s12 m4 l2">
                            <input type="date" id="from" name="arrival_date" class="form-control" value="{{ old('arrival_date') }}">
                            <label for="from">Arrival Date</label>
                        </div>
                        <div class="input-field col s12 m4 l2">
                            <input type="date" id="to" name="departure_date" class="form-control" value="{{ old('departure_date') }}">
                            <label for="to">Departure Date</label>
                        </div>
                        <div class="input-field col s12 m4 l2">
                            <button type="submit" class="btn form-btn form-control" style="background-color:cornflowerblue !important;color:white !important;">Submit</button>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>


            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-12 ftco-animate">
                        @if(count($room_type->images) > 0)
                        <div class="single-slider owl-carousel">
                            @foreach($room_type->images as $image)
                            <div class="item">
                                <div class="room-img">
                                    <img src="{{ '/storage/room_types/'.$image->name }}" alt="{{ $image->caption }}">
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <div class="col-md-12 room-single mt-4 mb-5 ftco-animate">
                        <h2 class="mb-4">{{ $room_type->name }}</h2>
                        <p>{{ $room_type->description }}</p>
                        <div class="d-md-flex mt-5 mb-5">
                            <ul class="list">
                                @if($room_type->rooms->isNotEmpty())
                                <li>
                                    <span>Total Max:</span>
                                    {{ $room_type->rooms->sum('max_adult') + $room_type->rooms->sum('max_child') }} Persons
                                </li>
                                <li>
                                    <span>Max Adult:</span>
                                    {{ $room_type->max_adult }}
                                </li>
                                <li>
                                    <span>Max Child:</span>
                                    {{ $room_type->max_child }}
                                </li>
                                @else
                                <li><span>No rooms available for this type.</span></li>
                                @endif
                                <li><span>Free Meal:</span> {{ $room_type->free_meal == 1 ? 'Yes' : 'No' }}</li>

                            </ul>

                            <ul class="list ml-md-5">
                                <li><span>Room Service:</span> {{ $room_type->room_service==true ? "Available" : "Not Available" }}</li>
                                <li><span>Size:</span> {{ $room_type->size }} sq. feet</li>
                                <li><span>Bed:</span> {{ $room_type->bed == null ? '--' : $room_type->bed }}</li>
                                <!-- <li><span>Bed:</span> 1</li> -->
                            </ul>
                        </div>
                        <p>When she reached the first hills of the Italic Mountains, she had a last view back on the skyline of her hometown Bookmarksgrove, the headline of Alphabet Village and the subline of her own road, the Line Lane. Pityful a rethoric question ran over her cheek, then she continued her way.</p>
                    </div>
                    @if(count($room_type->facilities) > 0)
                    <div class="col-md-12 room-single ftco-animate mb-3 mt-3">
                        <h3>Facilities</h3>
                        <p class="mb-4">All of the following facilities come with the room.</p>
                        <ul class="list-inline">
                            @foreach($room_type->facilities as $facility)
                            <li class="list-inline-item text-center">
                                <img src="{{ '/storage/facilities/' . $facility->icon }}" alt="{{ $facility->name }}" class="img-fluid" width="50">
                                <p class="mt-2">{{ $facility->name }}</p>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="col-md-12 properties-single ftco-animate mb-2 mt-4">
                        <div class="row">
                            <div class="col-md-12">
                                <ul class="list-unstyled">
                                    @if(count($room_type->rooms) > 0)
                                    @foreach($room_type->rooms as $room)
                                    @if(count($room->reviews) > 0)
                                    @foreach($room->reviews as $review)
                                    <li class="media mb-4">
                                        <img class="mr-3" src="{{ '/storage/avatars/' . $review->room_booking->user->avatar }}" alt="{{ $review->room_booking->user->first_name }}" width="64">
                                        <div class="media-body">
                                            <h5 class="mt-0 mb-1">{{ $review->room_booking->user->first_name . ' ' . $review->room_booking->user->last_name }}
                                                @if($review->rating > 0)
                                                <span>{{ $review->rating }} <i class="fa fa-star" aria-hidden="true"></i></span>
                                                @endif
                                            </h5>
                                            <span class="text-muted">{{ \Carbon\Carbon::parse($review->updated_at)->diffForHumans() }}</span>
                                            <p>{{ $review->review }}</p>
                                        </div>
                                    </li>
                                    @endforeach
                                    @endif
                                    @endforeach
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div> <!-- .col-md-8 -->
            <div class="col-lg-4 sidebar ftco-animate pl-md-5">


                <div class="sidebar-box ftco-animate">
                    <h4 class="mb-4"><b>Review &amp; Ratings</b></h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="overall-rating">
                                <h5>Overall Ratings</h5>
                                <small>
                                    <span>{{ $room_type->getAggregatedRating() }} <i class="fa fa-star" aria-hidden="true"></i></span>
                                    based on {{ $room_type->getRatingsCount() }} reviews
                                </small>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="sidebar-box ftco-animate">
                    <h3>Call us: {{ config('app.phone_number') }}</h3>
                    <small>We are available 24/7 Monday to Sunday <a href="#">Call Now</a></small>
                </div>
            </div>
        </div>
    </div>
</section> <!-- .section -->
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