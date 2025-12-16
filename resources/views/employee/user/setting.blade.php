@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4">
        <div>
            <h4>Reset Password</h4>
        </div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'dashboard/setting/', 'class' => 'col s12')) !!}
        {{ Form::hidden('_method', 'PUT') }}
        @csrf

        <div class="row mb-3">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>New Password</label>
                    <input name="password" type="password" class="form-control border-input {{ $errors->has('password') ? ' invalid' : '' }}" id="userPassword" required>

                    @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                    @endif
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input name="password_confirmation" type="password" class="form-control border-input {{ $errors->has('password_confirmation') ? ' invalid' : '' }}" equalTo="#userPassword" required>
                    @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Submit <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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