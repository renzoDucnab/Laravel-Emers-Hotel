@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header  ">
        <div class="row">
            <div class="text-lg-start mt-3 mt-lg-0">
                <a href="{{url('admin/employee/create')}}" class="btn btn-primary"><i class="fa-solid fa-plus mx-1 fw-bold fs-4"></i> Add New Employee</a>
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
                        <th class="text-start text-lg-start">Schedule Time From</th>
                        <th class="text-start text-lg-start">Schedule Time To</th>
                        <th class="text-start text-lg-start">Role</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Action</th>

                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @unless($employees->count())
                    @else
                    @foreach($employees as $index => $employee)
                    <tr>
                        <td class="text-start text-lg-start">
                            {{$index+1}}
                        </td>
                        <td class="text-start text-lg-start">{{ $employee->first_name." ".$employee->last_name }}</td>
                        <td class="text-start text-lg-start">
                            {{ $employee->phone }}
                        </td>
                        <td class="text-start text-lg-start">{{ $employee->email }}</td>
                        <td class="text-start text-lg-start">{{ $employee->address }}</td>
                        <td class="text-start text-lg-start">
                            @if($employee->employeeSchedule)
                            {{ date('h:i A', strtotime($employee->employeeSchedule->time_from)) }}
                            @endif
                        </td>
                        <td class="text-start text-lg-start">
                            @if($employee->employeeSchedule)
                            {{ date('h:i A', strtotime($employee->employeeSchedule->time_to)) }}
                            @endif
                        </td>
                        <td class="text-start text-lg-start"> <span class="badge bg-secondary">{{ $employee->role }}</span></td>
                        <td class="text-start text-lg-start">
                            @if($employee->status == 1)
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
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('admin/employee/'.$employee->id.'/edit')}}">Edit</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="javascript:void(0)" onclick="delete_button()">Delete</a>

                                        {!! Form::open(array('id' => 'delete-employee', 'url' => 'admin/employee/'.$employee->id)) !!}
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
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('form#delete-employee').submit()
            }
        });

    }
</script>
@endpush