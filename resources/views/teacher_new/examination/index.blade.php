@extends(view_teacher.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'Examination Center')
<style type="text/css">
  .right-button{
    padding: 8px 4px 10px 7px;
  }
  .status-round{
    width: 15px !important;
    height: 15px !important;
    font-size: 0.65em !important;
    margin-left: -10px;
  }
  .status-incomplete
  {
    float: left;
  }
  .wrapper-status
  {
    width: 140px;
  }
</style>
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

<div class="row g-2 mb-2">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Examination')}}</h5>
     
    </div>
  </div>
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">

          
            <div class="col-md-3">
              <select id="sort_by" name="sort_by" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                <option value="">Sort By</option>
                <option value="id_desc">Relevance</option>
                <option value="date_asc">Date (Old to Recent)</option>
                <option value="date_desc">Date (Recent to Old)</option>
              </select>
            </div>

            <div class="col-md-3">
              <select id="status" name="status" class="form-select select2 announcement_search" data-allow-clear="true" data-placeholder="All Statuses" style="width:100%">
              
                <option value="">All Statuses</option>
                <option value="c">Marked For All</option>
                <option value="n">Incomplete</option>
                <option value="p">Unmarked</option>
              </select>
            </div>

        

            <div class="col-md-3 mb-3">
              <input type="text" name="exam_name" id="exam_name" value="" placeholder="Examination Name" class="form-control">
            </div>
  
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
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
          <th>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Schedule') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Duration') }}</th>
          <th>{{ __('adminstaticword.Marks') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('teacher.examination.index')}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/teacher/examination.js?v=".time())}}'></script>
<script>

  var zoomPage = "{{ route('teacher.myclass.showMeeting') }}";
  // var zoomfstJoin = "{{ route('teacher.proctoring.exam', ':examination_id') }}";
  var zoomfstJoin = "{{ route('teacher.proctoring.exam', [':examination_id', ':assign_teacher_id']) }}";
  var clearZoomSession = "{{ route('teacher.myclass.zoom.session') }}";

  $(document).on('click', '#zoom_exam_proc', function(e) {
      e.preventDefault(); 
      
      let examinationId = $(this).data('examination_id');
      let assignTeacherId = $(this).data('assign_teacher_id');
      let zoomStartUrl = $(this).data('url');
      var zoomJoinUrl = zoomfstJoin.replace(':examination_id', examinationId);
      let $this = $(this);
      
      $this.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
      
      $.ajax({
          url: zoomJoinUrl,
          type: "POST",
          data: {
            assign_teacher_id: assignTeacherId,
            _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
          },
          success: function(response) {
              console.log("Join response:", response);
              $this.prop('disabled', false).html('<i class="fas fa-video text-primary"></i>');
              
              if(response.success && response.redirect) {
                  console.log("Opening Zoom page:", zoomPage);
                  window.open(zoomPage, "_blank");
                  
                  setTimeout(function() {
                      $.ajax({
                          url: clearZoomSession,
                          type: "GET",
                          success: function() {
                              console.log("Zoom session cleared");
                          },
                          error: function() {
                              console.log("Error clearing zoom session");
                          }
                      });
                  }, 2 * 60 * 1000);
              } else {
                  alert(response.message || "Failed to join meeting");
              }
          },
          error: function(xhr, status, error) {
              console.log("AJAX Error Details:", xhr);
              $this.prop('disabled', false).html('<i class="fas fa-video text-primary"></i>');
              
              let errorMessage = "Failed to join meeting";
              if(xhr.responseJSON && xhr.responseJSON.message) {
                  errorMessage = xhr.responseJSON.message;
              }
              alert(errorMessage);
          }
      });
  });

  // $(document).on('click', '#zoom_exam_proc', function(e) {
  //   e.preventDefault();
    
  //   let examinationId = $(this).data('examination_id');
  //   let zoomStartUrl = $(this).data('url');
    
  //   // Check if zoom start URL is available
  //   if (!zoomStartUrl) {
  //       alert("No proctoring session available for this examination");
  //       return;
  //   }
    
  //   console.log("Opening Zoom URL:", zoomStartUrl);
    
  //   // Directly open the zoom start URL in a new window
  //   window.open(zoomStartUrl, "_blank");
  // });
</script>
@endsection