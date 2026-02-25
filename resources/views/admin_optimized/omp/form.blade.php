@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Routine Management</a>
</li>
<li class="breadcrumb-item">
  <a href={{$route_list}}>{{$parent_title}}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-9 col-sm-12 mb-3">
              <div class="form-group">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.OMP') }} {{ __('adminstaticword.Type') }} </label>
                <select id="omp_id" name="omp_id" class="form-select select2" data-allow-clear="true" data-placeholder="All">
                  <option value="">All</option>
                  @foreach ($omp_list as $program)
                  <option value="{{ $program->omp_id }}" {{ (!empty($row->omp_id) && $program->omp_id==$row->omp_id) ? 'selected' : ''}}>{{ $program->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-9 col-sm-12 mb-3">
              <div class="form-group">
                <label for="title" class="form-label">{{ __('adminstaticword.AccountId') }} <span class="text-danger">*</span></label>
                <input type="text" id="zoom_account_id" name="zoom_account_id" class="form-control" placeholder="" value="{{isset($row) ? $row->zoom_account_id : ''}}" required>
              </div>
            </div>
            <div class="col-md-9 col-sm-12 mb-3">
              <div class="form-group">
                <label for="title" class="form-label">{{ __('adminstaticword.ClientID') }} <span class="text-danger">*</span></label>
                <input type="text" id="zoom_client_id" name="zoom_client_id" class="form-control" placeholder="" value="{{isset($row) ? $row->zoom_client_id : ''}}" required>
              </div>
            </div>
            <div class="col-md-9 col-sm-12 mb-3">
              <div class="form-group">
                <label for="title" class="form-label">{{ __('adminstaticword.ClientSecret') }} <span class="text-danger">*</span></label>
                <input type="text" id="zoom_client_secret" name="zoom_client_secret" class="form-control" placeholder="" value="{{isset($row) ? $row->zoom_client_secret : ''}}" required>
              </div>
            </div>
            <div class="col-md-9 col-sm-12 mb-3">
              <div class="form-group">
                <label for="title" class="form-label">User ID<span class="text-danger">*</span></label>
                <input type="text" id="zoom_user_id" name="zoom_user_id" class="form-control" placeholder="Email" value="{{isset($row) ? $row->zoom_user_id : ''}}" required>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        @if(permissionCheck(['omp.create.save']))
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        @endif
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/omp.js?v=".RELEASE_VERSION)}}'></script>
@endsection