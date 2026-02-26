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
<form action="{{ route('bulkimport.studentSignatureUpload', ['slug' => $slug]) }}" name="user-form" method="POST" id="user-form" enctype="multipart/form-data">
  @csrf
  <div class="row mt-sm-n4">
    <div class="col-12">
      <!-- <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
        <a href="{{ route('bulkimport.index') }}" class="show-listView"><i class="fas fa-arrow-left text-muted"></i></a>
        <h5 class="card-header">Student Profile Image</h5>
          <div class="demo-inline-spacing d-flex justify-content-md-between"> 
            <button type="submit" class="btn btn-primary waves-effect waves-light float-end publish-button" id="submit"> {{ __('adminstaticword.Upload') }}</button>
          </div>
      </div> -->
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
        <div class="d-flex justify-content-start gap-2">
          <a href="{{ route('bulkimport.index') }}" class="show-listView"><i class="fas fa-arrow-left text-muted"></i></a>
          <h5 class="card-header">Student Signature</h5>
        </div>
      
        <div class="demo-inline-spacing"> 
          <button type="submit" class="btn btn-primary waves-effect waves-light float-end publish-button" id="submit"> {{ __('adminstaticword.Upload') }}</button>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="dropzone needsclick" id="dropzone-multi">
          <div class="dz-message needsclick">
            Drop files here or click to upload
            <span class="note needsclick">(You can upload only one zip file at once.)</span>
          </div>
          <div class="fallback">
            <!-- <input name="attachment" type="file" /> -->
            <input name="file" type="file" />
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/bulk_import_student_signature.js?v=".RELEASE_VERSION)}}'></script>
@endsection
