@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Notification</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Inbox</a>
</li>
@endsection
@section('title', 'View')

@section('body')

<div class="row">
  <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h4 class="card-header">Notification Title</h4>
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
            <a href="#" class="btn btn-primary waves-effect waves-light" 
                data-bs-toggle="popover"
                data-bs-placement="bottom"
                data-bs-content='Click here to Sent Notification in this organization'
                title='Add Notification'>
                <i class="ti ti-download me-1"></i>Download Attachment
            </a>
          </div>
      </div>
  </div>
</div>  

<div class="col-md-12">
    <div class="card">
        <p class="mt-2 mb-2 pl-2">Notification content Here</p>
    </div>
</div>

@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/notificationpanel.js")}}'></script>
@endsection