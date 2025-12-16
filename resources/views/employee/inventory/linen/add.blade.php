@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Add Linen Item</h4>
        </div>
        <div><a href="{{ url('employee-dashboard/linen') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'employee-dashboard/linen/', 'id' => 'linen-add-form')) !!}
        {{ Form::hidden('_method', 'POST') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Type<star>*</star></label>
                    <select name="type" class="form-control border-input">
                        <option selected disabled>-- Choose Type --</option>
                        @forelse($linen_types as $lt)
                        <option value="{{ $lt->id }}">{{ $lt->name }}</option>
                        @empty
                        <option selected>No data found.</option>
                        @endforelse
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Size<star>*</star></label>
                    <input type="text" name="size" class="form-control border-input" value="{{ old('size') }}">
                </div>
            </div>

        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Material<star>*</star></label>
                    <input type="text" name="material" class="form-control border-input" value="{{ old('material') }}">
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Quantity<star>*</star></label>
                    <input type="number" name="qty" class="form-control border-input" value="{{ old('qty') }}">
                </div>
            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Add Item <i class="fa-solid fa-plus mx-1 fw-bold fs-4"></i>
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