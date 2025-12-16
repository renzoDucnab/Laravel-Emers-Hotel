@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header  ">
        <div class="d-flex justify-content-between">
            <div>
                <form method="GET" action="{{ route('admin.room_type.report') }}">
                    <div class="input-group">
                        <input type="text" id="start_date" name="start_date" class="form-control" placeholder="Start Date" required>
                        <input type="text" id="end_date" name="end_date" class="form-control" placeholder="End Date" required>
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                    </div>
                </form>
            </div>
            <div class="text-lg-start mt-3 mt-lg-0">
                <a href="{{ url('admin/room_type/create') }}" class="btn btn-primary"><i class="fa-solid fa-plus mx-1 fw-bold fs-4"></i> Add New Room Type</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive table-card p-3">
            <table class="table text-nowrap mb-0 table-centered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr class="">
                        <th class="text-start text-lg-start">Table ID</th>
                        <th class="text-start text-lg-start">Name</th>
                        <th class="text-start text-lg-start">Bed</th>
                        <th class="text-start text-lg-start">Free Meal</th>
                        <th class="text-start text-lg-start">Cost Per Day</th>
                        <th class="text-start text-lg-start">Discount</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Action</th>

                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @unless($room_types->count())
                    @else
                    @foreach($room_types as $index => $room_type)
                    <tr>
                        <td class="text-start text-lg-start">
                            {{$index+1}}
                        </td>
                        <td class="text-start text-lg-start">{{ $room_type->name }}</td>
                        <td class="text-start text-lg-start">{{ $room_type->bed == null ? '--' : $room_type->bed  }}</td>
                        <td class="text-start text-lg-start">{{ $room_type->free_meal == 1 ? 'Yes' : 'No' }}</td>
                        <td class="text-start text-lg-start">{{ config('app.currency').' '. number_format($room_type->cost_per_day, 2) }}</td>
                        <td class="text-start text-lg-start">{{ $room_type->discount_percentage."%" }}</td>
                        <td class="text-start text-lg-start">
                            @if($room_type->status == 1)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-danger">Inactive</span>
                            </button>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">


                            <div class="dropdown">
                                <a class="btn btn-icon btn-sm btn-ghost rounded-circle" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i data-feather="more-vertical" class="icon-xs"></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('admin/room_type/'.$room_type->id.'/image')}}">Room Details</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('admin/room_type/'.$room_type->id.'/room')}}">Room</a></li>

                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('admin/room_type/'.$room_type->id.'/edit')}}">Edit</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="javascript:void(0)" onclick="delete_button()">Delete</a>

                                        {!! Form::open(array('id' => 'delete-room_type', 'url' => 'admin/room_type/'.$room_type->id)) !!}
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
            text: "You want to delete the room type. Deleting room type will also delete its rooms and its room bookings.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('form#delete-room_type').submit()
            }
        });

    }

    $(document).ready(function() {
        // Initialize date pickers
        $('#start_date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });
        $('#end_date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });
    });
    
</script>
@endpush