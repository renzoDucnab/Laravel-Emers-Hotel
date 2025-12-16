@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Add Room with available Room Types</h4>
        </div>
        <div><a href="{{url('admin/room_type/'.$room_type->id.'/room')}}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/room_type/'.$room_type->id.'/room', 'id' => 'room_type-add-form')) !!}
        {{ Form::hidden('_method', 'POST') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-12">

                <div class="form-group">
                    <label>Room Number<star>*</star></label>
                    <input type="text" name="room_number" class="form-control border-input" placeholder="" value="{{ old('room_number') }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Available Person<star>*</star></label>
                    <input type="number" name="available_person" readonly class="form-control border-input" placeholder="" value="{{ old('available_person') ?? 2 }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Maximum Number of Adult<star>*</star></label>
                    <input type="text" name="max_adult" class="form-control border-input" value="{{ old('max_adult') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Maximum Number of Children<star>*</star></label>
                    <input type="text" name="max_child" class="form-control border-input" value="{{ old('max_child') }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5" class="form-control border-input" placeholder="">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1" @if (Input::old('status')=='1' ) selected="selected" @endif>Active
                        </option>
                        <option value="0" @if (Input::old('status')=='0' ) selected="selected" @endif>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Add Room <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
            </button>
        </div>
        <div class="clearfix"></div>
        {!! Form::close() !!}
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        function updateAvailablePersons() {
            var maxAdult = parseInt($('input[name="max_adult"]').val()) || 0;
            var maxChild = parseInt($('input[name="max_child"]').val()) || 0;
            $('input[name="available_person"]').val(maxAdult + maxChild);
        }

        $('input[name="max_adult"], input[name="max_child"]').on('input', function() {
            updateAvailablePersons();
        });

        // Initialize the available person field on page load
        updateAvailablePersons();
    });
</script>
@endpush