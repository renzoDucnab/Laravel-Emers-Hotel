@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header  ">

        <div class="d-flex justify-content-between">
            <div>
                <form method="GET" action="{{ route('admin.customer.report') }}">
                    <div class="input-group">
                        <input type="text" id="start_date" name="start_date" class="form-control" placeholder="Start Date" required>
                        <input type="text" id="end_date" name="end_date" class="form-control" placeholder="End Date" required>
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                    </div>
                </form>
            </div>
            <div class="text-lg-start mt-3 mt-lg-0">
                <a href="{{url('admin/user/create')}}" class="btn btn-primary"><i class="fa-solid fa-plus mx-1 fw-bold fs-4"></i> Add New User</a>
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
                        <th class="text-start text-lg-start">Phone</th>
                        <th class="text-start text-lg-start">Email</th>
                        <th class="text-start text-lg-start">Address</th>
                        <th class="text-start text-lg-start">Role</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Action</th>

                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @unless($users->count())
                    @else
                    @foreach($users as $index => $user)
                    <tr>
                        <td class="text-start text-lg-start">
                            {{$index+1}}
                        </td>
                        <td class="text-start text-lg-start">{{ $user->first_name." ".$user->last_name }}</td>
                        <td class="text-start text-lg-start">
                            {{ $user->phone }}
                        </td>
                        <td class="text-start text-lg-start">{{ $user->email }}</td>
                        <td class="text-start text-lg-start">{{ $user->address }}</td>
                        <td class="text-start text-lg-start"> <span class="badge bg-secondary">{{ $user->role }}</span></td>
                        <td class="text-start text-lg-start">
                            @if($user->status == 1)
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
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('admin/user/'.$user->id.'/edit')}}">Edit</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="javascript:void(0)" onclick="delete_button()">Delete</a>

                                        {!! Form::open(array('id' => 'delete-user', 'url' => 'admin/user/'.$user->id)) !!}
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
            text: "After you delete the user, all user room and events bookings will also be deleted.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('form#delete-user').submit()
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