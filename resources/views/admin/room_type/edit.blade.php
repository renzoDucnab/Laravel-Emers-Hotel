@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Room Type</h4>
        </div>
        <div><a href="{{ route('room_type.index') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/room_type/'.$room_type->id, 'id' => 'room_type-edit-form')) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Room Type Name<star>*</star></label>
                    <input type="text" name="name" class="form-control border-input" value="{{ $room_type->name }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Discount<star>*</star></label>
                    <input type="number" name="discount_percentage" id="discount_percentage" class="form-control border-input" value="{{ $room_type->discount_percentage  }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Total Bed<star>*</star></label>
                    <input type="text" name="bed" class="form-control border-input"  value="{{ $room_type->bed  }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Free Meal<star>*</star></label>
                    <select name="free_meal" id="free_meal" class="form-control border-input" value="{{ old('free_meal')  }}">
                        <option value="1" @if ($room_type->free_meal == 1) selected="selected" @endif>Yes</option>
                        <option value="0" @if ($room_type->free_meal == '0') selected="selected" @endif>No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Cost Per Day<star>*</star></label>
                    <input type="text" name="cost_per_day" class="form-control border-input" value="{{ $room_type->cost_per_day }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Size in feet<star>*</star></label>
                    <input type="text" name="size" class="form-control border-input" value="{{ $room_type->size }}">
                </div>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Facilities</label>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="form-group">
                @forelse($facilities as $facility)
                <div class="form-check form-switch  me-2  d-inline-block">
                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" name="facility[{{$facility->id}}]" value="{{ $facility->name }}" @if ($room_type->facilities->contains($facility->id)) checked="" @endif>
                    <label class="form-check-label" for="flexSwitchCheckChecked">{{ $facility->name }}</label>
                </div>

                @empty
                <p>Sorry, no facilities available</p>
                @endforelse
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5" class="form-control border-input">{{ $room_type->description }}</textarea>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Availability Status</label>
                    <select name="room_service" id="room_service" class="form-control">
                        <option value="1" @if ($room_type->room_service == '1') selected="selected" @endif>Available
                        </option>
                        <option value="0" @if ($room_type->room_service == '0') selected="selected" @endif>
                            Unavailable
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1" @if ($room_type->status == '1') selected="selected" @endif>Active
                        </option>
                        <option value="0" @if ($room_type->status == '0') selected="selected" @endif>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Room Type <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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
        var $validator = $("#room_type-edit-form").validate({
            rules: {
                name: {
                    required: true,
                    minlength: 5,
                    maxlength: 50
                },
                description: {
                    maxlength: 800
                },
                gender: {
                    required: true
                }
            }
        });

    });
</script>
@endpush