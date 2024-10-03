@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Notification</a>
</li>
@endsection
@section('title', 'Default ')

@section('body')

<div class="row">
  <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h4 class="card-header">Default Notification </h4>
      </div>
  </div>
</div>  

<div>
    <div class="card">
    <div class="card-datatable table-responsive">
        <table class="datatables-static table display nowrap">
        <thead>
            <tr>
            <th>EVENT</th>
            <th>TYPE</th>
            <th>STATUS</th>
            <th>MODIFIED BY</th>
            <th>ACTION</th>
            </tr>
        </thead>
        </table>
    </div>
    </div>
</div>

@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/notificationpanel.js")}}'></script>
@endsection