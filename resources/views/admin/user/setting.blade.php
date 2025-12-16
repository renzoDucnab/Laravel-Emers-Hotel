@extends('layouts.admin')

@section('content')


<div class="card mb-4">
    <div class="card-header mb-4">
        <div>
            <h4>Reset Password</h4>
        </div>
    </div>
    <div class="card-body pt-0">

        {!! Form::open(array('url' => 'admin/user/'.Auth::user()->id.'/setting', 'files' => true, 'id'=>'passwordValidation')) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Password</label>
                    <input class="form-control" name="password" id="registerPassword" type="password" required="true" />
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input class="form-control" name="password_confirmation" id="registerPasswordConfirmation" type="password" required="true" equalTo="#registerPassword" />
                </div>
            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Password <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
            </button>
        </div>

        <div class="clearfix"></div>
        {!! Form::close() !!}

    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#passwordValidation').validate();
    });
</script>
@endpush