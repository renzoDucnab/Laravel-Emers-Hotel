@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header">

        My Room Bookings

        @foreach ($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
        @endforeach

        @if(Session::has('flash_message'))
        <p style="color:forestgreen">{{ Session::get('flash_title') }}, {{ Session::get('flash_message') }}</p>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive table-card">
            <table class="table text-nowrap mb-0 table-centered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr class="">
                        <th class="text-start text-lg-start">Room No</th>
                        <th class="text-start text-lg-start">Type</th>
                        <th class="text-start text-lg-start">Arrival</th>
                        <th class="text-start text-lg-start">Departure</th>
                        <th class="text-start text-lg-start">Total Cost</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Payment</th>
                        <th class="text-start text-lg-start">Action</th>

                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @forelse($room_bookings as $index => $room_booking)
                    <tr>
                        <td class="text-start text-lg-start">{{ $room_booking->room->room_number}}</td>
                        <td class="text-start text-lg-start">{{ $room_booking->room->room_type->name}}</td>
                        <td class="text-start text-lg-start">{{ $room_booking->arrival_date }}</td>
                        <td class="text-start text-lg-start">{{ $room_booking->departure_date }}</td>
                        <td class="text-start text-lg-start">Php {{ $room_booking->room_cost }}</td>
                        <td class="text-start text-lg-start">
                            @if($room_booking->status == "pending")
                            <span class="label label-default">Pending</span>
                            @elseif($room_booking->status == "checked_in")
                            <span class="label label-primary">Checked In</span>
                            @elseif($room_booking->status == "checked_out")
                            <span class="label label-success">Checked Out</span>
                            @else
                            <span class="label label-danger">Cancelled</span>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">
                            @if($room_booking->payment == true)
                            <span class="db-success">Paid</span>
                            @else
                            <span class="db-not-success">Not Paid</span>
                            @endif

                        </td>

                        <td class="text-start text-lg-start">


                            <div class="dropdown">
                                <a class="btn btn-icon btn-sm btn-ghost rounded-circle" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i data-feather="more-vertical" class="icon-xs"></i>
                                </a>

                                <ul class="dropdown-menu">
                                    @if($room_booking->status !== "pending")
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('user-dashboard/room/booking/'.$room_booking->id.'/review')}}">Review</a></li>
                                    @endif
                                    @if($room_booking->status !== "cancelled")
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('user-dashboard/room/booking/'.$room_booking->id.'/cancel')}}">Cancel</a></li>
                                    @endif
                                </ul>
                            </div>

                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td>Sorry, no bookings found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $room_bookings->links() }}
    </div>
</div>
@endsection