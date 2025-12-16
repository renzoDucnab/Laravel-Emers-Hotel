@extends('layouts.admin')

@section('content')
<div class="card mb-4">
    <div class="card-header mb-4 d-flex justify-content-between">
        <div>
            <h4>Edit Cancellation Policy</h4>
        </div>
        <div><a href="{{ route('cancellation_policy.index') }}" class="btn btn-primary">Back <i class="fas fa-undo-alt mx-1 fw-bold fs-4"></i></a></div>
    </div>
    <div class="card-body pt-0">
        {!! Form::open(array('url' => 'admin/cancellation_policy/'.$c_policy->id, 'id' => 'cancellation_policy-edit-form')) !!}
        {{ Form::hidden('_method', 'PUT') }}
        {{ csrf_field() }}

        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Name<star>*</star></label>
                    <input type="text" name="name" class="form-control border-input" value="{{ $c_policy->name }}">
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Hours before cancellation<star>*</star></label>
                    <input type="number" name="hbc" id="hbc" class="form-control border-input" value="{{ $c_policy->hours_before_cancellation }}">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Refund percentage<star>*</star></label>
                    <input type="number" name="rp" id="rp" class="form-control border-input" value="{{  $c_policy->refund_percentage  }}">
                </div>
            </div>

        </div>


        <div class="card-footer p-0 pt-4">
            <button type="submit" class="btn btn-info text-white">Update Policy <i class="fa-solid fa-pen mx-1 fw-bold fs-4"></i>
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
        var $validator = $("#cancellation_policy-edit-form").validate({
            rules: {
                name: {
                    required: true,
                },
                hbc: {
                    required: true
                },
                rp: {
                    required: true
                }
            }
        });

    });
</script>
@endpush