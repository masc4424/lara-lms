@extends(view_admin.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">{{ __("adminstaticword.Users") }}</a>
</li>
@endsection
@section('title', $title)
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form class="form-send-onboarding-mail" id="form_send_onboarding_mail" action="{{route('user.send_onboarding_mail')}}" method="post">
  {{ csrf_field() }}
  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
    <div class="col-md-3">
    <select id="user_type" name="user_type" class="form-select select2" data-allow-clear="true" data-placeholder="User Type">
      <option value="">User Type</option>
      @foreach($userTypes as $type)
        <option value="{{ strtolower($type) }}">{{ $type }}</option>
      @endforeach
    </select>
    </div>
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
      <button type="submit" class="btn btn-primary"><i class="ti ti-mail me-1"></i>Send Email</button>
    </div>
  </div>
  <div class="card">
    <div class="card-datatable table-responsive">
      <table class="datatables-ajax table display nowrap">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Name') }}</th>
            <th>User Type</th>
            <th>{{ __('adminstaticword.Email') }}</th>
            <th>{{ __('adminstaticword.Mobile') }}</th>
            <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</form>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    var dt_ajax_table = '.datatables-ajax';
    var config = {
        url: "{{ route('user.user-pending-request') }}",
        language: {
            searchPlaceholder: "Search users here",
        },
        columns: [
            { data: 'id', name: 'id', width: '5%', searchable: false, orderable: false },
            { data: 'full_name', name: 'full_name', width: '20%' },
            { data: 'user_type', name: 'user_type', width: '20%' },
            { data: 'email', name: 'email', width: '20%' },
            { data: 'mobile', name: 'mobile', width: '10%' },
            { data: 'action', width: '10%', orderable: false, searchable: false, className: "text-center" }
        ],
        columnDefs: [
            {
                targets: 0,
                render: function (data, type, full, meta) {
                    return '<input type="checkbox" class="dt-checkboxes form-check-input" name="email[]" value="'+full.email+'">';
                },
                checkboxes: {
                    selectRow: false,
                    selectAllRender: '<input type="checkbox" class="form-check-input">'
                }
            }
        ],
        order: [],
        select: {
            style: 'multi'
        }
    };

    loadDT(dt_ajax_table,config);

    $('#user_type').change(function() {
      config.data = {
        user_type: $('#user_type').val(),
        datatable:true
      };
      loadDT(dt_ajax_table,config); // Reload the DataTable based on the selected user_type
    });

    loadSelect2();
});
</script>
@endsection
