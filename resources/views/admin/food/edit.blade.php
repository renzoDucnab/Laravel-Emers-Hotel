@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Food from Menu</h4>
        </div>
        <div><a href="{{ route('food.index') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/food/'.$food->id, 'id' => 'food-add-form', 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Food Name<star>*</star></label>
                    <input type="text" name="name" class="form-control border-input" value="{{ $food->name }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Type<star>*</star></label>
                    <select name="type" id="type" class="form-control">
                        <option value="Appetizer" @if ($food->type == 'Appetizer') selected="selected" @endif>Appetizer
                        </option>
                        <option value="Soup" @if ($food->type == 'Soup') selected="selected" @endif>Soup
                        </option>
                        <option value="Salad" @if ($food->type == 'Salad') selected="selected" @endif>Salad
                        </option>
                        <option value="Main Course" @if ($food->type == 'Main Course') selected="selected" @endif>Main Course
                        </option>
                        <option value="Dessert" @if ($food->type == 'Dessert') selected="selected" @endif>Dessert
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12" align="center">
                <img height="70px" width="70px" src="{{'/storage/foods/'.$food->image}}" />
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Image<star>*</star></label>
                    <input type="file" name="image" class="form-control border-input">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Price<star>*</star></label>
                    <input type="text" name="price" class="form-control border-input" value="{{ $food->price }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5" class="form-control border-input">{{ $food->description }}</textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1" @if ($food->status == '1') selected="selected" @endif>Active
                        </option>
                        <option value="0" @if ($food->status == '0') selected="selected" @endif>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Food <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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

        var $validator = $("#food-add-form").validate({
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