@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Page</h4>
        </div>
        <div><a href="{{url('admin/page')}}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/page/'.$page->id, 'id' => 'page-add-form', 'files' => true)) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">

            <div class="col-md-12">

                <div class="form-group mb-3">
                    <div class="form-group">
                        <label>Title<star>*</star></label>
                        <input type="text" name="title" class="form-control border-input" value="{{ $page->title }}">
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label>Description</label>
                    <textarea name="description" rows="5" class="form-control border-input" placeholder="Ex: Lorem Ipsum">{{ $page->description }}</textarea>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1" @if ($page->status == '1') selected="selected" @endif>Active
                        </option>
                        <option value="0" @if ($page->status == '0') selected="selected" @endif>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>
        </div>

        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Page <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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

        var $validator = $("#page-add-form").validate({
            rules: {
                name: {
                    required: true,
                    minlength: 5,
                    maxlength: 50
                },
                description: {
                    maxlength: 200
                },
                gender: {
                    required: true
                }
            }
        });
    });
</script>
@endpush