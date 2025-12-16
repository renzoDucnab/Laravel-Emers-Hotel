@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Add User</h4>
        </div>
        <div><a href="{{ route('user.index') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/user/'.$user->id, 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Firstname<star>*</star></label>
                    <input type="text" name="first_name" class="form-control border-input" value="{{$user->first_name}}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Lastname<star>*</star></label>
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
                    <input type="text" name="phone" class="form-control border-input" placeholder="Phone Number" value="{{$user->phone}}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Address<star>*</star></label>
                    <input type="text" name="address" class="form-control border-input" placeholder="Home Address" value="{{$user->address}}">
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
            <div class="col-md-6">
                <div class="form-group">
                    <label>Email<star>*</star></label>
                    <input type="email" name="email" class="form-control border-input" placeholder="ex: hari@gmail.com" value="{{$user->email}}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Password<star>*</star></label>
                    <input type="password" name="password" class="form-control border-input" placeholder="Leave this field blank to keep same password">
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1" @if($user->status == 1)
                            selected="selected"
                            @endif
                            >Active</option>
                        <option value="0" @if($user->status == 0)
                            selected="selected"
                            @endif
                            >Inactive</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update User <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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