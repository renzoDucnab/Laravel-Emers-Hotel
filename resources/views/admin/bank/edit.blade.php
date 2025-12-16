@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Bank</h4>
        </div>
        <div><a href="{{ route('bank.index')}}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/bank/'.$bank->id, 'id' => 'bank-edit-form', 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">


            <div class="row mb-2">
                <div class="col-md-12" align="center">
                    <img height="150" width="150" rel="tooltip" alt="{{ $bank->bank_qr }}" src="{{'/storage/bank/'. $bank->bank_qr }}" />
                </div>
            </div>

            <div class="col-md-12 mb-3">
                <div class="form-group mb-3">
                    <label>QR Code<star>*</star></label>
                    <input type="file" name="bank_qr" class="form-control border-input">
                </div>
            </div>

            <div class="col-md-12 mb-3">

                <div class="form-group mb-3">
                    <label>Bank Name</label>
                    <input type="text" name="bank_name" class="form-control border-input" value="{{ $bank->bank_name }}">
                </div>
            </div>

            <div class="col-md-12 mb-3">
                <div class="form-group mb-3">
                    <label>Bank Number</label>
                    <input type="text" name="bank_number" class="form-control border-input" value="{{ $bank->bank_number }}">
                </div>
            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Bank <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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