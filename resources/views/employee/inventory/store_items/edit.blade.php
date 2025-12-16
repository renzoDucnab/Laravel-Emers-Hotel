@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Store Item</h4>
        </div>
        <div><a href="{{ url('employee-dashboard/store_item') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'employee-dashboard/store_item/'.$storeitem->id, 'id' => 'storeitem-edit-form')) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Name<star>*</star></label>
                    <input type="text" name="name" class="form-control border-input" value="{{ $storeitem->name }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Price<star>*</star></label>
                    <input type="number" name="price" class="form-control border-input" value="{{ $storeitem->price }}">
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
                        <option value="{{ $category->category }}" @if ($find_category==$category->category) selected="selected" @endif>{{ $category->category }}</option>
                        @empty
                        <option selected>No data found.</option>
                        @endforelse
                    </select>
                </div>
            </div>

            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Subcategory<star>*</star></label>
                    <select class="form-control border-input" id="subcategory" name="subcategory_id" disabled>
                        <option value="">Select a category first</option>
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
    $(document).ready(function() {

        var find_category = "{{ $find_category }}";
        var find_sub_category = "{{ $storeitem->category_id }}";

        $('#category').change(function() {
            var category = $(this).val();
            $('#subcategory').empty().append('<option value="">Loading...</option>').prop('disabled', true);
            // AJAX request to fetch subcategories from the server
            $.ajax({
                url: '{{ url("/employee-dashboard/store_item/get-subcategories") }}/' + category,
                type: 'GET',
                success: function(response) {
                    $('#subcategory').empty().append('<option value="">Select a subcategory</option>');
                    $.each(response, function(id, name) {
                        var option = '<option value="' + id + '"';
                        if (find_sub_category == id) {
                            option += ' selected="selected"';
                        }
                        option += '>' + name + '</option>';
                        $('#subcategory').append(option);
                    });
                    $('#subcategory').prop('disabled', false);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });

        if (find_category) {
            $('#category').val(find_category).trigger('change');
        }
    });
</script>

@endpush