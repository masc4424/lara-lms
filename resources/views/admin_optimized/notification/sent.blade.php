@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Notification</a>
</li>
@endsection
@section('title', 'Sent')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
@endsection
@section('body')
@if ($notification_count == 0)
<div class="card d-flex align-items-center justify-content-center">
    <div class="text-center">
        <img class="w-75" src="{{ asset('images/notificationpanel/Sent (zero).png') }}" alt="No Message Inbox">
    </div>
    <h4 class="text-center mb-2">
        Still nothing to report ! No notification sent so far.
    </h4>
    <p class="text-center mb-2">
        click on the button below to create your first notification.
    </p>
    @if(permissionCheck(['admin_notification_create_button','All Permission']))
        <a href="{{route('notification.create_notification')}}" class="btn btn-primary waves-effect waves-light mb-2" 
            data-bs-toggle="popover"
            data-bs-placement="bottom"
            data-bs-content='Click here to Sent Notification in this organization'
            title='Add Notification'>
            <i class="ti ti-plus me-1"></i>Create
        </a>
    @endif
</div>
@else
<div class="row">
  <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h4 class="card-header">Sent Notification</h4>
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
            @if(permissionCheck(['admin_notification_create_button','All Permission']))
                <a href="{{route('notification.create_notification')}}" class="btn btn-primary waves-effect waves-light" 
                    data-bs-toggle="popover"
                    data-bs-placement="bottom"
                    data-bs-content='Click here to Sent Notification in this organization'
                    title='Add Notification'>
                    <i class="ti ti-plus me-1"></i>Create
                </a>
            @endif
          </div>
      </div>
  </div>
</div> 
<div class="row g-2 mb-2">
    <div class="col">
        <div class="accordion" id="accordionExample">
            <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                        Advance Search
                    </button>
                </h2>
                <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label" for="type">status</label>
                                <select id="is_sent" name="is_sent" data-allow-clear="true" data-placeholder="Status" class="select2 form-select">
                                    <option value="">Select status</option>
                                    <option value="y">Sent</option>
                                    <option value="n">Pending</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2">
                                    <label class="form-label" for="start_date">From</label>
                                    <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                                        <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
                                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2">
                                    <label class="form-label" for="end_date">Till</label>
                                    <div class="input-group datepicker end-datepicker" id="datepickerEnd" data-enddatepicker=".end-datepicker">
                                        <input type="text" id="end_date" name="end_date" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
                                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center mt-3 text-center">
                            <div class="col-md-6">
                                <a href="#" class="btn btn-label-primary waves-effect">
                                    Reset
                                </a>
                                <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.title') }}</th>  
          <th>{{ __('adminstaticword.subject') }}</th>        
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endif
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{__('adminstaticword.Notification')}}",
    ajaxUrl = "{{route('notification.sent')}}";
</script>
<script src='{{asset(theme."assets/page/notification_sent.js?v=".RELEASE_VERSION)}}'></script>
@endsection