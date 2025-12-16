@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Restaurant Item</h4>
        </div>
        <div><a href="{{ url('employee-dashboard/restaurant_item') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'employee-dashboard/restaurant_item/'.$restaurant->id, 'id' => 'restaurantitem-add-form')) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Name<star>*</star></label>
                    <input type="text" name="name" class="form-control border-input" value="{{ $restaurant->name }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Price<star>*</star></label>
                    <input type="number" name="price" class="form-control border-input" value="{{ $restaurant->price }}">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Categories<star>*</star></label>
                    <select name="category" class="form-control border-input" id="category">
                        <option selected disabled>-- Choose Category --</option>
                        @forelse($categories as $category)
                        <option value="{{ $category->id }}"  @if ($restaurant->category_id == $category->id) selected="selected" @endif>{{ $category->category }}</option>
                        @empty
                        <option selected>No data found.</option>
                        @endforelse
                    </select>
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