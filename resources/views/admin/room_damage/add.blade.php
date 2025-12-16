@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Create Room Damage</h4>
        </div>
        <div><a href="{{ route('room_damage.index') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/room_damage/', 'id' => 'room_damage-add-form')) !!}
        {{ Form::hidden('_method', 'POST') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Name<star>*</star></label>
                    <input type="text" name="name" class="form-control border-input" value="{{ old('name') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Amount<star>*</star></label>
                    <input type="number" name="amount" id="amount" class="form-control border-input" value="{{ old('amount') }}">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1" @if (Input::old('status')=='1' ) selected="selected" @endif>Active</option>
                        <option value="0" @if (Input::old('status')=='0' ) selected="selected" @endif>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Add Room Damage <i class="fa-solid fa-plus mx-1 fw-bold fs-4"></i>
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
        var $validator = $("#room_damage-add-form").validate({
            rules: {
                name: {
                    required: true,
                },
                amount: {
                    required: true
                }
            }
        });

    });
</script>
@endpush