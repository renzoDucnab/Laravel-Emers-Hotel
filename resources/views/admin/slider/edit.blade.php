@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Slider</h4>
        </div>
        <div><a href="{{ route('slider.index') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/slider/'.$image->id, 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row">
            <div class="col-md-12" align="center">
                <img height="250px" width="600px" src="{{'/storage/slider/'.$image->name}}" />
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Image<star>*</star></label>
                    <input type="file" name="image" class="form-control border-input">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Small Title<star>*</star></label>
                    <input type="text" name="small_title" class="form-control border-input" value="{{ $image->small_title  }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Big Title<star>*</star></label>
                    <input type="text" name="big_title" class="form-control border-input" value="{{ $image->big_title  }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Link<star>*</star></label>
                    <input type="text" name="link" class="form-control border-input" placeholder="ex: www.facebook.com/emers-hotel" value="{{ $image->link }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Link Text<star>*</star></label>
                    <input type="text" name="link_text" class="form-control border-input" placeholder="ex: Visit Now" value="{{ $image->link_text }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5" class="form-control border-input">{{ $image->description }}</textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1" @if ($image->status == '1') selected="selected" @endif>Active
                        </option>
                        <option value="0" @if ($image->status == '0') selected="selected" @endif>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Slider <i class="fa-solid fa-plus mx-1 fw-bold fs-4"></i>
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