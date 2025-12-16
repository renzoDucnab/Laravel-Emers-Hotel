@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Linen Item</h4>
        </div>
        <div><a href="{{ url('employee-dashboard/linen') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'employee-dashboard/linen/'.$linen->id, 'id' => 'linen-edit-form')) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Type<star>*</star></label>
                    <select name="type" class="form-control border-input">
                        <option selected disabled>-- Choose Type --</option>
                        @forelse($linen_types as $lt)
                        <option value="{{ $lt->id }}" @if ($lt->id == $linen->type_id) selected="selected" @endif>{{ $lt->name }}</option>
                        @empty
                        <option selected>No data found.</option>
                        @endforelse
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Size<star>*</star></label>
                    <input type="text" name="size" class="form-control border-input" value="{{ $linen->size }}">
                </div>
            </div>

        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Material<star>*</star></label>
                    <input type="text" name="material" class="form-control border-input" value="{{ $linen->material }}">
                </div>
            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Item <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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