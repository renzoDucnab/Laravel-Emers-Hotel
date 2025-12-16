@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Room Image</h4>
        </div>
        <div><a href="{{ route('facility.index') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/facility/'.$facility->id, 'id' => 'facility-add-form')) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Facility Name<star>*</star></label>
                    <input type="text" name="name" class="form-control border-input" value="{{ $facility->name }}">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1" @if ($facility->status == '1') selected="selected" @endif>Active
                        </option>
                        <option value="0" @if ($facility->status == '0') selected="selected" @endif>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Facility <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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