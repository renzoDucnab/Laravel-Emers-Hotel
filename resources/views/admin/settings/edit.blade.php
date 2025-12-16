@extends('layouts.admin')

@section('content')


<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Settings</h4>
        </div>
        <div><a href="{{ url('admin/settings') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">

        {!! Form::open(array('url' => 'admin/settings/'.$setting->id.'/update', 'id' => 'setting-edit-form', 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-2">
            <div class="col-md-12" align="center">
                <img src="{{ asset($setting->company_logo) }}" alt="Image" width="100" />
            </div>
        </div>


        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Company Logo<star>*</star></label>
                    <input type="file" name="logo" class="form-control border-input">
                </div>
            </div>
        </div>


        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Company Name<star>*</star></label>
                    <input type="text" name="name" class="form-control border-input" value="{{ $setting->company_name }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Company Address<star>*</star></label>
                    <input type="text" name="address" class="form-control border-input" value="{{ $setting->company_address }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Company Email<star>*</star></label>
                    <input type="email" name="email" class="form-control border-input" value="{{ $setting->company_email }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Company Phone<star>*</star></label>
                    <input type="number" name="phone" class="form-control border-input" value="{{ $setting->company_phone }}">
                </div>
            </div>
        </div>





    </div>
    <div class="card-footer p-4">
        <button type="submit" class="btn btn-info text-white">Update Settings <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
        </button>
    </div>

    <div class="clearfix"></div>
    {!! Form::close() !!}

</div>
@endsection
@push('scripts')

@endpush