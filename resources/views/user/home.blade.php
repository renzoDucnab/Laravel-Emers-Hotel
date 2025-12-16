@extends('layouts.dashboard')

@section('content')
<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
        <!-- Page header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="mb-2 mb-lg-0">
                <h3 class="mb-0  text-white">Hi {{ Auth::user()->first_name." ".Auth::user()->last_name }}</h3>
            </div>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-4 col-lg-6 col-md-12 col-12 mb-5">
        <!-- card -->
        <div class="card h-100 card-lift">
            <!-- card body -->
            <div class="card-body">
                <!-- heading -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-0">Room Bookings</h4>
                    </div>
                    <div class="icon-shape icon-md bg-primary-soft text-primary rounded-2">
                        <i data-feather="briefcase" height="20" width="20"></i>
                    </div>
                </div>
                <!-- project number -->
                <div class="lh-1">
                    <h1 class=" mb-1 fw-bold">{{ $total_room_bookings }}</h1>
                    <!-- <p class="mb-0"><span class="text-dark me-2">2</span>Completed</p> -->
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-6 col-md-12 col-12 mb-5">
        <!-- card -->
        <div class="card h-100 card-lift">
            <!-- card body -->
            <div class="card-body">
                <!-- heading -->
                <div class="d-flex justify-content-between align-items-center
            mb-3">
                    <div>
                        <h4 class="mb-0">Event Bookings</h4>
                    </div>
                    <div class="icon-shape icon-md bg-primary-soft text-primary
              rounded-2">
                        <i data-feather="users" height="20" width="20"></i>
                    </div>
                </div>
                <!-- project number -->
                <div class="lh-1">
                    <h1 class="  mb-1 fw-bold">{{ $total_event_bookings }}</h1>
                    <!-- <p class="mb-0"><span class="text-dark me-2">1</span>Completed</p> -->
                </div>
            </div>
        </div>

    </div>
    <div class="col-xl-4 col-lg-6 col-md-12 col-12 mb-5">
        <!-- card -->
        <div class="card h-100 card-lift">
            <!-- card body -->
            <div class="card-body">
                <!-- heading -->
                <div class="d-flex justify-content-between align-items-center
            mb-3">
                    <div>
                        <h4 class="mb-0">Due Payments</h4>
                    </div>
                    <div class="icon-shape icon-md bg-primary-soft text-primary
              rounded-2">
                        <i data-feather="target" height="20" width="20"></i>
                    </div>
                </div>
                <!-- project number -->
                <div class="lh-1">
                    <h1 class="  mb-1 fw-bold">{{ $total_pending_payments }}</h1>
                    <!-- <p class="mb-0"><span class="text-success me-2">5%</span>Completed</p> -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- row  -->

<!-- row  -->
<div class="row ">
    <div class="col-xl-12 col-12 mb-5">
        <!-- card  -->
        <div class="card">
            <!-- card header  -->
            <div class="card-header ">
                <h4 class="mb-0">Room Bookings</h4>
                <p>Upcoming hotel bookings here</p>
            </div>
            <!-- table  -->
            <div class="card-body">
                <div class="table-responsive table-card">
                    <table class="table text-nowrap mb-0 table-centered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Room No</th>
                                <th>Type</th>
                                <th>Arrival</th>
                                <th>Departure</th>
                                <th>Total Cost</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($room_bookings as $index => $room_booking)
                            <tr>
                                <td>
                                    {{ $room_booking->room->room_number}}
                                </td>
                                <td>{{ $room_booking->room->room_type->name}}</td>
                                <td>{{ $room_booking->arrival_date }}</td>
                                <td>{{ $room_booking->departure_date }}</td>
                                <td>Php {{ $room_booking->room_cost }}</td>
                                <td>
                                    @if($room_booking->status == "pending")
                                    <span class="badge bg-danger">Pending</span>
                                    @elseif($room_booking->status == "checked_in")
                                    <span class="badge bg-primary">Checked In</span>
                                    @elseif($room_booking->status == "checked_out")
                                    <span class="badge bg-success">Checked Out</span>
                                    @else
                                    <span class="badge bg-warning">Cancelled</span>
                                    @endif
                                </td>
                                <td>
                                    @if($room_booking->payment == 1)
                                    <span class="badge bg-success">Paid</span>
                                    @elseif($room_booking->payment == 3)
                                    <span class="badge bg-secondary">For Confirmation...</span>
                                    @else
                                    <span class="badge bg-danger">Not Paid </span>
                                    @endif
                                </td>
                                <td>
                                    @if($room_booking->payment == 1)
                                    <span class="badge bg-success">Booking Paid <i class="me-2 icon-sm dropdown-item-icon text-white" data-feather="check"></i></span>
                                    @elseif($room_booking->payment == 3)
                                    <img src="{{ asset('storage/uploads/waiting.gif') }}" width="30">
                                    @else
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#payment" data-title="Process Payment" data-uid="{{ $room_booking->user_id}}" data-transacid="{{ $room_booking->id}}" data-transactype="Room Booking" data-action="{{ url('user-dashboard/payment') }}">Proceed on Payment</button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td>Oppss, no room bookings found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- row  -->
<div class="row ">
    <!-- card  -->
    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-5 mb-xl-5">
        <div class="card h-100">
            <!-- card header  -->
            <div class="card-header">
                <h4 class="mb-0"> My Event Bookings </h4>
                <p>Your event bookings here.</p>
            </div>
            <!-- table  -->
            <div class="card-body">
                <div class="table-responsive table-card">
                    <table class="table text-nowrap mb-0 table-centered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Event</th>
                                <th>Venue</th>
                                <th>Date</th>
                                <th>No of Tickets</th>
                                <th>Total Cost</th>
                                <th>Status</th>
                                <th>Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($event_bookings as $index => $event_booking)
                            <tr>
                                <td>{{ $index+1 }}</td>
                                <td>{{ $event_booking->event->name}}</td>
                                <td>{{ $event_booking->event->venue}}</td>
                                <td>{{ $event_booking->event->date}}</td>
                                <td>{{ $event_booking->number_of_tickets }}</td>
                                <td>Php {{ $event_booking->total_cost }}</td>
                                <td>
                                    @if($event_booking->status == true)
                                    <span class="badge bg-success">Active</span>
                                    @else
                                    <span class="badge bg-danger">Cancelled</span>
                                    @endif
                                </td>
                                <td>
                                    @if($event_booking->payment == true)
                                    <span class="badge bg-success">Paid</span>
                                    @else
                                    <span class="badge bg-danger">Not Paid</span>
                                    @endif
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td>Oppss, no event bookings found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- card  -->
    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-5 mb-xl-0">
        <div class="card h-100">
            <!-- card header  -->
            <div class="card-header">
                <h4 class="mb-0">My Reviews </h4>
            </div>
            <!-- table  -->
            <div class="card-body">
                <div class="table-responsive table-card" data-simplebar="" style="max-height: 380px;">
                    <table class="table text-nowrap mb-0 table-centered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Hotel Booking</th>
                                <th>Review Date</th>
                                <th>Rating</th>
                                <th>Booking Review</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($room_booking_with_reviews as $room_booking)
                            <tr>
                                <td>
                                    @if($room_booking->status == "cancelled")
                                    <span class="badge bg-danger">Cancelled</span>
                                    @elseif($room_booking->status == "checked_in")
                                    <span class="badge bg-primary">Checked In</span>
                                    @elseif($room_booking->status == "checked_out")
                                    <span class="badge bg-success">Checked Out</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($room_booking->review->updated_at)->format('Y-m-d') }}</td>
                                <td>{{ $room_booking->review->rating }}/5</td>
                                <td> {{ $room_booking->review->review }}</td>
                                <td>
                                    <div class="dropdown dropstart">
                                        <a class="btn btn-icon btn-ghost btn-sm rounded-circle" href="#!" role="button" id="dropdownTeamOne" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="icon-xs" data-feather="more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownTeamOne">
                                            <a class="dropdown-item d-flex align-items-center" href="{{ url('dashboard/room/booking/'.$room_booking->review->id.'/review') }}">Update Review</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td>Sorry, you have not submitted any reviews yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Modal -->
<div class="modal fade" id="payment" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Process Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {!! Form::open(array('url' => '', 'id' => 'payment-form', 'files' => true)) !!}
            {{ Form::hidden('_method', 'POST') }}
            {{ csrf_field() }}
            <div class="modal-body">
                <input type="hidden" id="transaction_id" name="transaction_id">
                <input type="hidden" id="transaction_type" name="transaction_type">
                <input type="hidden" id="user_id" name="user_id">
                <input type="hidden" name="submission_token" value="{{ $submissionToken }}">

                <div class="form-group mb-3">
                    <label>Choose Payment<star>*</star></label>
                    <select name="payment" class="form-control border-input" id="payment-method">
                        <option>-- Select Payment Method --</option>
                        @forelse($banks as $bank)
                        <option value="{{ $bank->id }}" data-qrimg="{{ '/storage/bank/'. $bank->bank_qr }}" data-number="{{ $bank->bank_number }}"> {{ $bank->bank_name }}</option>
                        @empty
                        <option selected disabled>No data found.</option>
                        @endforelse
                    </select>
                </div>

                <div class="form-group mb-3 d-none" id="qr-code-group">
                    <label>QR Code</label>
                    <img id="qr-code" src="" alt="QR Code" class="img-fluid">
                </div>

                <div class="form-group mb-3 d-none" id="bank-number-group">
                    <label>Bank Number</label>
                    <input type="text" id="bank-number" class="form-control border-input" readonly>
                </div>

                <div class="form-group">
                    <label>Proof of Payment<star>*</star></label>
                    <input type="file" name="proof_payment" class="form-control border-input">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submit-btn">Save changes</button>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#payment-method').change(function() {
            var selectedOption = $(this).find('option:selected');
            var qrImg = selectedOption.data('qrimg');
            var bankNumber = selectedOption.data('number');

            if (qrImg && bankNumber) {
                $('#qr-code').attr('src', qrImg);
                $('#bank-number').val(bankNumber);
                $('#qr-code-group').removeClass('d-none');
                $('#bank-number-group').removeClass('d-none');
            } else {
                $('#qr-code-group').addClass('d-none');
                $('#bank-number-group').addClass('d-none');
            }
        });

        var paymentModal = document.getElementById('payment')
        paymentModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget

            var uid = button.getAttribute('data-uid')
            var input_uid = paymentModal.querySelector('#user_id')
            input_uid.value = uid

            var transact_id = button.getAttribute('data-transacid')
            var input_transacid = paymentModal.querySelector('#transaction_id')
            input_transacid.value = transact_id

            var transact_type = button.getAttribute('data-transactype')
            var input_transactype = paymentModal.querySelector('#transaction_type')
            input_transactype.value = transact_type

            var title = button.getAttribute('data-title')
            var modalTitle = paymentModal.querySelector('.modal-title')
            modalTitle.textContent = title

            var action = button.getAttribute('data-action')
            var form = paymentModal.querySelector('#payment-form')
            form.setAttribute('action', action)
        });

        $('#submit-btn').click(function() {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to proceed with the payment?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $(this).attr('disabled', true);
                    $('#payment-form').submit();
                }
            });
        });
    });
</script>
@endpush