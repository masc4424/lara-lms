@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __('adminstaticword.Notification') }}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('notification.inbox')}}">{{ __('adminstaticword.Inbox') }}</a>
</li>
@endsection
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('title', 'View')
@section('body')
<div class="row">
  <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h4 class="card-header">{{$message_detail->msg_title}}</h4>
          @if(isset($message_detail->attachment) && !empty($message_detail->attachment))
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
            <a href="{{App\Helpers\ImageHelper::file_get_path('notification_file/'.$message_detail->attachment)}}" target="_blank" class="btn btn-primary waves-effect waves-light" 
                data-bs-toggle="popover"
                data-bs-placement="bottom"
                data-bs-content='Click here to Sent Notification in this organization'
                title='Add Notification'>
                <i class="ti ti-download me-1"></i>Download Attachment
            </a>
          </div>
          @endif
      </div>
  </div>
</div>  
<div class="col-md-12">
    <div class="card">
      <div class="card-body">
        {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($message_detail->msg_body) !!}
      </div>    
    </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/notificationpanel.js?v=".RELEASE_VERSION)}}'></script>
@endsection