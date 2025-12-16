@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <a href="{{url('admin/room_type/'.$room_type->id.'/room/create')}}" class="btn btn-primary"><i class="fa-solid fa-plus mx-1 fw-bold fs-4"></i> Add New Room</a>
        </div>
        <div><a href="{{ url('admin/room_type') }}" class="btn btn-primary">Back to Room Type <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body">
        <div class="table-responsive table-card p-3">
            <table class="table text-nowrap mb-0 table-centered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr class="">
                        <th class="text-start text-lg-start">Table ID</th>
                        <th class="text-start text-lg-start">Room Number</th>
                        <th class="text-start text-lg-start">Available Person</th>
                        <th class="text-start text-lg-start">Availability</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Action</th>

                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @unless($room_type->rooms->count())
                    @else
                    @foreach($room_type->rooms as $index => $room)
                    <tr>
                        <td class="text-start text-lg-start">
                            {{$index+1}}
                        </td>

                        <td class="text-start text-lg-start">
                            {{ $room->room_number }}
                        </td>

                        <td class="text-start text-lg-start">
                            {{ $room->available_person }}
                        </td>

                        <td class="text-start text-lg-start">
                            @if($room->available == 1)
                            <span class="badge bg-primary">Available</span>
                            @else
                            <span class="badge bg-info">Booked / Room Occupied
                            </span>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">
                            @if($room->status == 1)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-danger">Inactive
                            </span>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">


                            <div class="dropdown">
                                <a class="btn btn-icon btn-sm btn-ghost rounded-circle" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i data-feather="more-vertical" class="icon-xs"></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('admin/room_type/'.$room_type->id.'/room/'.$room->id.'/edit')}}">Edit</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="javascript:void(0)" onclick="delete_button()">Delete</a>

                                        {!! Form::open(array('id' => 'delete-room', 'url' => 'admin/room_type/'.$room_type->id.'/room/'.$room->id)) !!}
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
            text: "After you delete the room. All room bookings will also be deleted.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('form#delete-room').submit();
            }
        });

    }
</script>
@endpush