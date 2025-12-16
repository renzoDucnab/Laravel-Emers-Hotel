@extends('layouts.admin')

@section('content')


<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Event to Menu</h4>
        </div>
        <div><a href="{{ route('event.index') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">

        {!! Form::open(array('url' => 'admin/event/'.$event->id, 'id' => 'event-edit-form', 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Event Name<star>*</star></label>
                    <input type="text" name="name" class="form-control border-input" value="{{ $event->name }}">
                </div>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-md-12" align="center">
                <img height="450px" width="500px" src="{{'/storage/events/'.$event->image}}" />
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control border-input">
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Price<star>*</star></label>
                    <input type="text" name="price" class="form-control border-input"  value="{{ $event->price }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Capacity<star>*</star></label>
                    <input type="text" name="capacity" class="form-control border-input"  value="{{ $event->capacity }}">
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Date<star>*</star></label>
                    <input type="date" name="date" class="form-control datepicker" value="{{$event->date}}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Venue<star>*</star></label>
                    <input type="text" name="venue" class="form-control border-input" value="{{ $event->venue }}">
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5" class="form-control border-input">{{ $event->description }}</textarea>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1" @if ($event->status == '1') selected="selected" @endif>Active
                        </option>
                        <option value="0" @if ($event->status == '0') selected="selected" @endif>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Event <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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
    
        var $validator = $("#event-edit-form").validate({
            rules: {
                name: {
                    required: true,
                    minlength: 5,
                    maxlength: 50
                },
                description: {
                    maxlength: 200
                }
            }
        });
    });
</script>

@endpush