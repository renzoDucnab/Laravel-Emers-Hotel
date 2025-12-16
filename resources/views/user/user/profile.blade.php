@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4">
        <div>
            <h4>Edit Profile</h4>
        </div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'user-dashboard/profile/', 'class' => 'col s12', 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        @csrf

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>First Name</label>
                    <input name="first_name" type="text" class="form-control border-input {{ $errors->has('first_name') ? ' invalid' : '' }}" value="{{ $user->first_name }}" required autofocus>

                    @if ($errors->has('first_name'))
                    <span class="help-block">
                        <strong>{{ $errors->first('first_name') }}</strong>
                    </span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Last Name</label>
                    <input name="last_name" type="text" class="form-control border-input  {{ $errors->has('last_name') ? ' invalid' : '' }}" value="{{ $user->last_name }}" required>

                    @if ($errors->has('last_name'))
                    <span class="help-block">
                        <strong>{{ $errors->first('last_name') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" class="form-control border-input">
                        <option value="" disabled selected>Select Gender</option>
                        <option value="male" @if($user->gender == "male") selected="selected"@endif>Male
                        </option>
                        <option value="female" @if($user->gender == "female") selected="selected"@endif>Female
                        </option>
                        <option value="others" @if($user->gender == "others") selected="selected"@endif>Others
                        </option>
                    </select>
                    @if ($errors->has('gender'))
                    <span class="help-block">
                        <strong>{{ $errors->first('gender') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Phone</label>
                    <input name="phone" type="text" class="form-control border-input {{ $errors->has('phone') ? ' invalid' : '' }}" value="{{ $user->phone }}">
                    @if ($errors->has('phone'))
                    <span class="help-block">
                        <strong>{{ $errors->first('phone') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Address</label>
                    <input name="address" type="text" class="form-control border-input {{ $errors->has('address') ? ' invalid' : '' }}" value="{{ $user->address }}">
                    @if ($errors->has('address'))
                    <span class="help-block">
                        <strong>{{ $errors->first('address') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Profile Picture:</label>
                    <input name="avatar" type="file" class="form-control border-input {{ $errors->has('avatar') ? ' invalid' : '' }}" value="{{ $user->avatar }}">

                    @if ($errors->has('avatar'))
                    <span class="help-block">
                        <strong>{{ $errors->first('avatar') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Email Address</label>
                    <input name="email" type="email" class="form-control border-input {{ $errors->has('email') ? ' invalid' : '' }}" value="{{ $user->email }}" required>
                    @if ($errors->has('email'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label class="">About Me</label>
                    <textarea name="about" id="textarea" class="form-control border-input" data-length="300">{{ $user->about }}</textarea>

                    <span class="character-counter" style="float: right; font-size: 12px; height: 1px;"></span>
                    @if ($errors->has('about'))
                    <span class="help-block">
                        <strong>{{ $errors->first('about') }}</strong>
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