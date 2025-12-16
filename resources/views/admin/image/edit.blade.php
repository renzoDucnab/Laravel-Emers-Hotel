@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Room Image</h4>
        </div>
        <div><a href="{{url('admin/room_type/'.$room_type->id.'/image')}}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/room_type/'.$room_type->id.'/image/'.$image->id.'/edit', 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-4">
                <img  src="{{ asset('storage/room_types/' . $image->name) }}" class="mb-3 img img-thumbnail" />
            </div>

            <div class="col-md-8">

                <div class="form-group mb-3">
                    <label>Image<star>*</star></label>
                    <input type="file" name="image" class="form-control border-input">
                </div>

                <div class="form-group mb-3">
                    <label>Caption</label>
                    <input type="text" name="caption" class="form-control border-input" value="{{ $image->caption  }}">
                </div>

                <div class="form-group mb-3">
                    <label>Is Primary</label>
                    <select name="is_primary" id="is_primary" class="form-control">
                        <option value="1" @if ($image->is_primary == '1') selected="selected" @endif>Yes
                        </option>
                        <option value="0" @if ($image->is_primary == '0') selected="selected" @endif>
                            No
                        </option>
                    </select>
                </div>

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
            <button type="submit" class="btn btn-info text-white">Update Image <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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