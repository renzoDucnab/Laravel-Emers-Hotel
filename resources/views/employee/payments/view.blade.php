@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header  ">
        <div class="row">

        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive table-card p-3">
            <table class="table text-nowrap mb-0 table-centered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr class="">
                        <th class="text-start text-lg-start">Table ID</th>
                        <th class="text-start text-lg-start">Name</th>
                        <th class="text-start text-lg-start">Bank Name</th>
                        <th class="text-start text-lg-start">Transaction Type</th>
                        <th class="text-start text-lg-start">Room Type</th>
                        <th class="text-start text-lg-start">Room Cost</th>
                        <th class="text-start text-lg-start">Proof Payment</th>
                        <th class="text-start text-lg-start">Status</th>
                        <th class="text-start text-lg-start">Action</th>

                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @unless($transactions->count())
                    @else
                    @foreach($transactions as $index => $transaction)
                    <tr>
                        <td class="text-start text-lg-start">
                            {{$index+1}}
                        </td>
                        <td class="text-start text-lg-start">{{ $transaction->first_name.' '.$transaction->last_name }}</td>
                        <td class="text-start text-lg-start">{{ $transaction->bank_name }}</td>
                        <td class="text-start text-lg-start">{{ $transaction->transaction_type }}</td>
                        <td class="text-start text-lg-start">{{ $transaction->name }} <br><span class="fw-bold">Room number:  {{ $transaction->room_number }}</span></td>
                        <td class="text-start text-lg-start">Php {{ number_format($transaction->room_cost,2) }}</td>
                        <td class="text-start text-lg-start">
                            <img height="120px" width="120px" rel="tooltip" alt="{{ $transaction->bank_name }}" src="{{'/storage/uploads/'.$transaction->proof_payment}}" class="zoomable-image" />
                        </td>
                        <td class="text-start text-lg-start">
                            @if($transaction->status == 1)
                            <span class="badge bg-success">Payment Received</span>
                            @else
                            <span class="badge bg-danger">Awaiting for approval</span>
                            @endif
                        </td>
                        <td class="text-start text-lg-start">

                            @if($transaction->status == 1)
                            <span><small><i>Payment Okay</i></small> <i class="me-2 icon-sm dropdown-item-icon" data-feather="check"></i></span>
                            @else
                            <button class="btn btn-primary set-paid-btn" data-id="{{ $transaction->id }}">Set as Paid</button>
                            @endif

                           
                        </td>
                    </tr>
                    @endforeach
                    @endunless
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Proof of Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Proof of Payment" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<form id="setPaidForm" action="{{ url('employee-dashboard/set-payment') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="transaction_id" id="transactionId">
</form>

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

    $(document).ready(function() {
        $('.zoomable-image').on('click', function() {
            let src = $(this).attr('src');
            $('#modalImage').attr('src', src);
            $('#imageModal').modal('show');
        });

        $('.set-paid-btn').on('click', function() {
            let transactionId = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to set this transaction as paid. This will also mark it as checked out.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, set as paid!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#transactionId').val(transactionId);
                    $('#setPaidForm').submit();
                } else {
                    $('#transactionId').val('');
                }
            });
        });

    });
</script>
@endpush