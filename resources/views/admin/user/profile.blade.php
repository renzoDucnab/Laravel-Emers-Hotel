@extends('layouts.admin')

@section('content')


<div class="card mb-4">
    <div class="card-header mb-4">
        <div>
            <h4>Edit Profile</h4>
        </div>
    </div>
    <div class="card-body pt-0">

        {!! Form::open(array('url' => 'admin/user/'.Auth::user()->id.'/profile', 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>First Name<star>*</star></label>
                    <input type="text" name="first_name" class="form-control border-input" value="{{$user->first_name}}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Last Name<star>*</star></label>
                    <input type="text" name="last_name" class="form-control border-input" value="{{$user->last_name}}">
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Gender<star>*</star></label>
                    <select name="gender" id="gender" class="form-control">
                        <option selected="" disabled="">- Select Gender -</option>
                        <option value="male" @if($user->gender == "male")
                            selected="selected"
                            @endif
                            >Male
                        </option>
                        <option value="female" @if($user->gender == "female")
                            selected="selected"
                            @endif
                            >Female
                        </option>
                        <option value="others" @if($user->gender == "others")
                            selected="selected"
                            @endif
                            >Others
                        </option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Phone<star>*</star></label>
                    <input type="text" name="phone" class="form-control border-input"  value="{{$user->phone}}">
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Address<star>*</star></label>
                    <input type="text" name="address" class="form-control border-input" value="{{$user->address}}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Avatar<star>*</star></label>
                    <input type="file" name="avatar" class="form-control border-input">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Email<star>*</star></label>
                    <input type="email" name="email" class="form-control border-input" value="{{$user->email}}">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label>About Me<star>*</star></label>
                    <textarea name="about" rows="5" class="form-control border-input" >{{$user->about}}</textarea>
                </div>
            </div>
        </div>



        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Profile <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
            </button>
        </div>

        <div class="clearfix"></div>
        {!! Form::close() !!}

    </div>
</div>
@endsection
@push('scripts')
@endpush