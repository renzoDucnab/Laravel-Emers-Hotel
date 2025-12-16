@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="row">
            <div class="text-lg-start mt-3 mt-lg-0">
                <a href="{{url('employee-dashboard/store_item/create')}}" class="btn btn-primary">
                    <i class="fa-solid fa-plus mx-1 fw-bold fs-4"></i> Add Item
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-card p-3">
            <table class="table text-nowrap mb-0 table-centered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr class="">
                        <th class="text-start text-lg-start">Table ID</th>
                        <th class="text-start text-lg-start">Name</th>
                        <th class="text-start text-lg-start">Price</th>
                        <th class="text-start text-lg-start">Category</th>
                        <th class="text-start text-lg-start">Subcategory</th>
                        <th class="text-start text-lg-start">Qty. In</th>
                        <th class="text-start text-lg-start">Qty. Out</th>
                        <th class="text-start text-lg-start">Remaining</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Action</th>
                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @unless($storeitems->count())
                    @else
                    @foreach($storeitems as $index => $storeitem)
                    @php
                    $remaining = $storeitem->total_in - $storeitem->total_out;
                    @endphp
                    <tr>
                        <td class="text-start text-lg-start">
                            {{$index+1}}
                        </td>
                        <td class="text-start text-lg-start">{{ $storeitem->name }}</td>
                        <td class="text-start text-lg-start">{{ $storeitem->price }}</td>
                        <td class="text-start text-lg-start">{{ $storeitem->category }}</td>
                        <td class="text-start text-lg-start">{{ $storeitem->subcategory }}</td>
                        <td class="text-start text-lg-start">{{ $storeitem->total_in }}</td>
                        <td class="text-start text-lg-start">{{ $storeitem->total_out }}</td>
                        <td class="text-start text-lg-start">{{ $remaining }}</td>
                        <td class="text-start text-lg-start">
                            @if($remaining == 5)
                            <span class="badge bg-warning">Critical</span>
                            @elseif($remaining == 0)
                            <span class="badge bg-danger">Out of Stock</span>
                            @else
                            <span class="badge bg-success">Available</span>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">
                            <div class="dropdown">
                                <a class="btn btn-icon btn-sm btn-ghost rounded-circle" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i data-feather="more-vertical" class="icon-xs"></i>
                                </a>
                                <ul class="dropdown-menu">

                                    @if($remaining == 5)
                                    <li><a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#quantity" data-title="Quantity In" data-id="{{ $storeitem->store_inv_id}}" data-action="{{ url('employee-dashboard/store_item/qty-in') }}">Qty in</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#quantity" data-title="Quantity Out" data-id="{{ $storeitem->store_inv_id }}" data-action="{{ url('employee-dashboard/store_item/qty-out') }}">Qty out</a></li>
                                    @elseif($remaining == 0)
                                    <li><a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#quantity" data-title="Quantity In" data-id="{{ $storeitem->store_inv_id}}" data-action="{{ url('employee-dashboard/store_item/qty-in') }}">Qty in</a></li>
                                    @else
                                    <li><a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#quantity" data-title="Quantity In" data-id="{{ $storeitem->store_inv_id}}" data-action="{{ url('employee-dashboard/store_item/qty-in') }}">Qty in</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#quantity" data-title="Quantity Out" data-id="{{ $storeitem->store_inv_id }}" data-action="{{ url('employee-dashboard/store_item/qty-out') }}">Qty out</a></li>
                                    @endif
                            
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('employee-dashboard/store_item/'.$storeitem->id.'/edit')}}">Edit</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center" href="javascript:void(0)" onclick="delete_button()">Delete</a>
                                        {!! Form::open(array('id' => 'delete-storeitem', 'url' => 'employee-dashboard/store_item/'.$storeitem->id)) !!}
                                        {{ Form::hidden('_method', 'DELETE') }}
                                        {!! Form::close() !!}
                                    </li>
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

<!-- Modal -->
<div class="modal fade" id="quantity" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {!! Form::open(['url' => '', 'id' => 'storeitem-qty-form']) !!}
            {{ csrf_field() }}
            <div class="modal-body">
                <input type="hidden" id="storeitem_inv_id" name="storeitem_inv_id">
                <div class="form-group">
                    <label>Quantity<star>*</star></label>
                    <input type="number" name="qty" class="form-control border-input" value="{{ old('qty') }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
            {!! Form::close() !!}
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
            text: "You want to delete this item.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('form#delete-storeitem').submit()
            }
        });
    }

    var qtyModal = document.getElementById('quantity')
    qtyModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget

        var qtyin_id = button.getAttribute('data-id')
        var inputId = qtyModal.querySelector('#storeitem_inv_id')
        inputId.value = qtyin_id

        var title = button.getAttribute('data-title')
        var modalTitle = qtyModal.querySelector('.modal-title')
        modalTitle.textContent = title

        var action = button.getAttribute('data-action')

        var form = qtyModal.querySelector('#storeitem-qty-form')
        form.setAttribute('action', action)
    })
</script>
@endpush
