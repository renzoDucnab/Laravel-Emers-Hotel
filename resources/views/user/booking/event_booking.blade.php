@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header">

        My Event Bookings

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
                        <th class="text-start text-lg-start">No</th>
                        <th class="text-start text-lg-start">Event</th>
                        <th class="text-start text-lg-start">Venue</th>
                        <th class="text-start text-lg-start">Date</th>
                        <th class="text-start text-lg-start">No of Tickets</th>
                        <th class="text-start text-lg-start">Total Cost</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Payment</th>
                        <th class="text-start text-lg-start">Action</th>
                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @forelse($event_bookings as $index => $event_booking)
                    <tr>
                        <td class="text-start text-lg-start">{{ $index+1 }}</td>
                        <td class="text-start text-lg-start">{{ $event_booking->event->name}}</td>
                        <td class="text-start text-lg-start">{{ $event_booking->event->venue}}</td>
                        <td class="text-start text-lg-start">{{ $event_booking->event->date}}</td>
                        <td class="text-start text-lg-start">{{ $event_booking->number_of_tickets }}</td>
                        <td class="text-start text-lg-start">Php {{ $event_booking->total_cost }}</td>
                        <td class="text-start text-lg-start">
                            @if($event_booking->status == true)
                            <span class="db-success">Active</span>
                            @else
                            <span class="db-not-success">Cancelled</span>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">
                            @if($event_booking->payment == true)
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
                                    @if($event_booking->status == true)
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('user-dashboard/event/booking/'.$event_booking->id.'/cancel')}}">Cancel</a></li>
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
        {{ $event_bookings->links() }}
    </div>
</div>
@endsection