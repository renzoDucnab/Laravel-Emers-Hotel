@extends('layouts.dashboard')

@section('content')


<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Booking Status</h4>
        </div>
        <div><a href="{{ url('employee-dashboard/room_booking') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">

        {!! Form::open(array('url' => 'employee-dashboard/room_booking/'.$room_booking->id.'/edit')) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="pending" @if ($room_booking->status == 'pending') selected="selected" @endif>Pending
                        </option>
                        <option value="checked_in" @if ($room_booking->checked_in == 'checked_in') selected="selected" @endif>
                            Checked In
                        </option>
                        <option value="checked_out" @if ($room_booking->checked_out == 'checked_out') selected="selected" @endif>
                            Checked Out
                        </option>
                        <option value="cancelled" @if ($room_booking->cancelled == 'cancelled') selected="selected" @endif>
                            Cancelled
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="payment" id="payment" class="form-control">
                        <option value="1" @if ($room_booking->payment == '1') selected="selected" @endif>Paid
                        </option>
                        <option value="0" @if ($room_booking->payment == '0') selected="selected" @endif>
                            Not Paid
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Booking <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
            </button>
        </div>

        <div class="clearfix"></div>
        {!! Form::close() !!}

    </div>
</div>
@endsection
@push('scripts')
<script>
</script>
@endpush