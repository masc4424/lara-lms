@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
@endsection
@section('title',$exam_details->name)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')
<style>
#uploadedAvatar {
    height:20px;
    width:20px;
  }
</style>
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-2">
      <div class="d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-start">
          <a href="javascript:history.back()" class="btn p-0">
            <i class="ti ti-arrow-left me-1"></i>
          </a>
        </div>
        <h5 class="card-header text-center flex-grow-1 mb-0">{{$exam_info->name}}</h5>
      </div>
      
      
   
    </div>
  </div>
</div>

<div class="row justify-content-center1">
  {{-- <div class="col-md-2 mb-4">
    <select id="sort_by" name="sort_by" class="form-select select2 search-data" data-allow-clear="true" data-placeholder="Sort By">
      <option value="">Sort By</option>
      <option value="name_asc">Name -- A to Z</option>
      <option value="name_desc">Name -- Z to A</option>
      <option value="score_asc">Score -- Low to High</option>
      <option value="score_desc">Score -- High to Low</option>
      <option value="reupload_yes">Reupload Requests First</option>
      <option value="escalated_yes">Escalated Students First</option>
    </select>
  </div> --}}
 {{-- <div class="col-md-2 mb-4">
    <select id="section" name="section" class="form-select select2 search-data" data-allow-clear="true" data-placeholder="Section (All)">
      <option value="">Section (All)</option>
      @foreach($sections as $section)
      <option value="{{$section->section_id}}">{{$section->name}}</option>
      @endforeach
    </select>
  </div> --}}

  <div class="col-md-2 mb-4">
    <select id="status" name="status" class="form-select select2 search-data" data-allow-clear="true" data-placeholder="Status">
      <option value="">Status</option>
      <option value="yts">Yet to start</option>
      <option value="au">Answersheet Upload</option>
      <option value="anu">Answersheet Not Upload</option>
      <option value="c">Completed</option>
      <option value="at">Attempted</option>
      <option value="nat">Not Attempted</option>
      <option value="e">Expired</option>
      <option value="ns">Not Submitted</option>
      <option value="p">Inprogress</option>
    </select>
  </div>

</div>

<div class="card mt-3" id="image-view-section">
  <div class="card-datatable table-responsive overflow-visible">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
         
          <th>Re-Upload Requests</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('checkIndividualPaper.live',['e',$id,$slot_invigilator_id])}}",
    ajaxUpdateStatusUrl = "";
    var updateEscalationUrl = "{{ route('update_escalation_status.live') }}";

</script>
<script src='{{asset(theme."assets/page/check_individual_paper_live.js?v=".time())}}'></script>
@endsection