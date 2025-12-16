@extends('layouts.admin')

@section('content')
<div class="card mb-4" style="height:200px;">
    <div class="card-body">
        <div class="table-responsive table-card p-3">
            <table class="table text-nowrap mb-0 table-centered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr class="">
                        <th class="text-start text-lg-start">Company Logo</th>
                        <th class="text-start text-lg-start">Company Name</th>
                        <th class="text-start text-lg-start">Company Address</th>
                        <th class="text-start text-lg-start">Company Email</th>
                        <th class="text-start text-lg-start">Company Phone</th>
                        <th class="text-start text-lg-start">Action</th>
                    </tr>
                </thead>
                <tbody style="text-align: left important;">
                    @if(isset($setting))
                    <tr>
                        <td class="text-start text-lg-start">
                            <img height="80px" width="100px" src="{{ asset($setting->company_logo) }}" alt="Image" width="100" />
                        </td>
                        <td class="text-start text-lg-start">{{ $setting->company_name }}</td>
                        <td class="text-start text-lg-start">{{ $setting->company_address }}</td>
                        <td class="text-start text-lg-start">{{ $setting->company_email }}</td>
                        <td class="text-start text-lg-start">{{ $setting->company_phone }}</td>
                        <td class="text-start text-lg-start">
                            <div class="dropdown">
                                <a class="btn btn-icon btn-sm btn-ghost rounded-circle" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i data-feather="more-vertical" class="icon-xs"></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{url('admin/settings/'. $setting->id.'/edit')}}">Edit</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @else
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    let table = $('#dataTable').DataTable({
        lengthChange: false,
        searching: false,
        paging: false,
        info: false,
        responsive: true,
        language: {
            "lengthMenu": "Display _MENU_ records",
            "zeroRecords": "No matching records found",
            "infoEmpty": "No records available",
            "infoFiltered": "(filtered from _MAX_ total records)",
            "info": "Showing _START_ to _END_ of _TOTAL_ records",
            "search": "Search:",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Prev"
            },
        },
        drawCallback: function(settings) {
            feather.replace();
        }
    });
</script>
@endpush