@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Users") }}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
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
  <input type="hidden" name="user_type" value="{{$user_type}}"/>
  <input type="hidden" name="action" value="bulk"/>
  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
    <h5 class="card-header">{{ $title }}</h5>
    @if(permissionCheck(['send_onboarding_mail','All Permission'])) 
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        <button type="submit" class="btn btn-primary"><i class="ti ti-mail me-1"></i>Send Email</button>
      </div>
    @endif
  </div>
  <div class="card">
    <div class="card-datatable table-responsive">
      <table class="datatables-ajax table display nowrap">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Email') }}</th>
            <th>{{ __('adminstaticword.Mobile') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</form>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
@endsection
@section('scripts')
<script>
$(document).ready(function() {
    var dt_ajax_table = '.datatables-ajax';
    var config = {
        url: "{{ route('user.user-pending-request',$user_type) }}",
        language: {
            searchPlaceholder: "Search users here",
        },
        columns: [
            { data: 'id', name: 'id', width: '5%', searchable: false, orderable: false },
            { data: 'full_name', name: 'full_name', width: '20%' },
            { data: 'email', name: 'email', width: '20%' },
            { data: 'mobile', name: 'mobile', width: '10%' },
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
