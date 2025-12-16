@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <!-- <div class="card-header  ">
        <div class="row">
            <div class="text-lg-start mt-3 mt-lg-0">
               
            </div>
        </div>
    </div> -->
    <div class="card-body">
        <div class="table-responsive table-card p-3">
            <table class="table text-nowrap mb-0 table-centered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr class="">
                        <th class="text-start text-lg-start">Table ID</th>
                        <th class="text-start text-lg-start">User</th>
                        <th class="text-start text-lg-start">Room Type</th>
                        <th class="text-start text-lg-start">Room Number</th>
                        <th class="text-start text-lg-start">Review</th>
                        <th class="text-start text-lg-start">Rating</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Action</th>

                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @unless($reviews->count())
                    @else
                    @foreach($reviews as $index => $review)
                    <tr>
                        <td class="text-start text-lg-start">
                            {{$index+1}}
                        </td>
                        <td class="text-start text-lg-start">{{ $review->room_booking->user->first_name." ".$review->room_booking->user->last_name }}</td>

                        <td class="text-start text-lg-start">{{ $review->room_booking->room->room_type->name }}</td>
                        <td class="text-start text-lg-start">{{ $review->room_booking->room->room_type->name }}</td>
                        <td class="text-start text-lg-start">{{ $review->review }}</td>
                        <td class="text-start text-lg-start">{{ $review->rating }}</td>
                        <td class="text-start text-lg-start">
                            @if($review->approval_status == "pending")
                            <span class="badge bg-danger">Pending</span>
                            @elseif($review->approval_status == "approved")
                            <span class="badge bg-success">Approved
                            </span>
                            @else
                            <span class="badge bg-warning">Rejected
                            </span>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">


                            <div class="dropdown">
                                <a class="btn btn-icon btn-sm btn-ghost rounded-circle" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i data-feather="more-vertical" class="icon-xs"></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('admin/review/'.$review->id.'/approve')}}">Approve</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('admin/review/'.$review->id.'/reject')}}">Reject</a></li>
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
</script>
@endpush