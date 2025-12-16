@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <div class="table-responsive table-card p-3">
            <table class="table text-nowrap mb-0 table-centered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr class="">
                        <th class="text-start text-lg-start">Table ID</th>
                        <th class="text-start text-lg-start">Type</th>
                        <th class="text-start text-lg-start">Booked By</th>
                        <th class="text-start text-lg-start">Payment</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Action</th>

                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @unless($room_bookings->count())
                    @else
                    @foreach($room_bookings as $index => $room_booking)
                    <tr>
                        <td class="text-start text-lg-start">
                            {{$index+1}}
                        </td>
                        <td class="text-start text-lg-start">
                            {{ $room_booking->room->room_type->name }} room number: {{ $room_booking->room->room_number }}
                        </td>
                        <td class="text-start text-lg-start">
                            {{ $room_booking->user->first_name." ".$room_booking->user->last_name }}<br>
                            <strong>Email: </strong>{{ $room_booking->user->email }}
                        </td>
                        <td class="text-start text-lg-start">
                            @if($room_booking->payment == 1)
                            <span class="badge bg-success">Paid</span>
                            @else
                            <span class="badge bg-danger">Not Paid
                            </span>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">
                            @if($room_booking->status == "pending")
                            <span class="badge bg-danger">Pending</span>
                            @elseif($room_booking->status == "checked_in")
                            <span class="badge bg-primary">Checked In
                            </span>
                            @elseif($room_booking->status == "checked_out")
                            <span class="badge bg-info">Checked Out
                            </span>
                            @elseif($room_booking->status == "canceled")
                            <span class="badge bg-warning">Canceled
                            </span>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">


                            <div class="dropdown">
                                <a class="btn btn-icon btn-sm btn-ghost rounded-circle" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i data-feather="more-vertical" class="icon-xs"></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('employee-dashboard/room_booking/'.$room_booking->id.'/edit')}}">Edit</a></li>
                                    {!! Form::open(array('id' => 'delete-room-booking', 'url' => 'employee-dashboard/room_booking/'.$room_booking->id)) !!}
                                    {{ Form::hidden('_method', 'DELETE') }}

                                    {!! Form::close() !!}
                                </ul>
                            </div>

                        </td>
                    </tr>
                    @endforeach
                    @endunless
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


@push('scripts')

<script type="text/javascript">
    let table = $('#dataTable').DataTable({
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'All']
        ],
        responsive: true,
        language: {
            "lengthMenu": "Display _MENU_ records",
            "zeroRecords": "No matching records found",
            "infoEmpty": "No records available",
            "infoFiltered": "(filtered from _MAX_ total records)",
            "info": "Showing _START_ to _END_ of _TOTAL_ records",
            "search": "Search:",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Prev"
            },
        },
        drawCallback: function(settings) {
            feather.replace();
        }
    });

    const delete_button = function() {

        Swal.fire({
            title: "Are you sure?",
            text: "After you delete the room booking.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('form#delete-room-booking').submit();
            }
        });

    }
</script>
@endpush