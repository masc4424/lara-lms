@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.BulkAction'))
@section('body')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css")}}' />
<style type="">
  a.disablehref {
    color: inherit;
}
</style>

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

@if(Session::has('error'))
<div class="alert alert-warning alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-warning me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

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

<form action="{{ route('bulkimport.profileImageUpload') }}" name="user-form" method="POST" id="user-form" enctype="multipart/form-data">
  @csrf
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-body">
        <div class="dropzone needsclick" id="dropzone-multi">
          <div class="dz-message needsclick">
            Drop files here or click to upload
            <span class="note needsclick">(You can only upload one file at once. Make a .zip file if you want to upload multiple files.)</span>
          </div>
          <div class="fallback">
            <!-- <input name="attachment" type="file" /> -->
            <input name="file" type="file" />
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12">    
    <div class="demo-inline-spacing"> 
      <button type="submit" class="btn btn-primary mt-3 waves-effect waves-light float-end publish-button" id="submit"> {{ __('adminstaticword.Upload') }}</button>
    </div>
  </div>
</form>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/bulk_import_profile_image.js?v=".RELEASE_VERSION)}}'></script>
@endsection
