@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
@endsection
@section('title', 'Live Exam')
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
<div class="row g-2 mb-4">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Live Exam</h5>
     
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
@foreach($slots as $key => $slot)
  <div class="accordion mb-3" id="examSlotAccordion{{ $key }}">
    <div class="accordion-item">
      <h2 class="accordion-header mb-4" id="headingSlot{{ $key }}">
        <button class="accordion-button px-3 py-2 d-flex justify-content-between align-items-center"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapseSlot{{ $key }}"
                aria-expanded="true"
                aria-controls="collapseSlot{{ $key }}">

          <div class="align-items-center d-flex justify-content-between w-100">
            <div class="d-flex flex-column me-3">
              <div class="fw-bold">
                {{ $slot->slot_name }} <i class="ti ti-info-circle text-primary"></i>
              </div>

              <div class="d-flex align-items-center mt-2">
                @if(!empty($slot->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$slot->user_img))
                  <img src="{{ AWS_PATH_SHOW }}/profile_img/{{ $slot->user_img }}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar">
                @else
                  {!! default_user_profile_image($slot->invigilator_full_name[0],'avatar me-2 rounded-circle avatar-img','uploadedAvatar') !!}
                @endif
                <small class="text-muted">{{ $slot->invigilator_full_name }}</small>
              </div>
            </div>

            <div class="text-end me-3" style="margin-top: -20px;">
              <div class="fw-semibold">{{ $slot->total_students }} Students</div>
            </div>

            <div class="text-end me-3">
              <div class="fw-semibold">{{ \Carbon\Carbon::parse($slot->exam_start_at)->format('h:i A') }}</div>
              <small class="text-muted">on {{ \Carbon\Carbon::parse($slot->exam_start_at)->format('d-M-Y') }}</small>
            </div>

            <div class="text-end me-3">
              <div class="fw-semibold">{{ \Carbon\Carbon::parse($slot->exam_end_at)->format('h:i A') }}</div>
              <small class="text-muted">on {{ \Carbon\Carbon::parse($slot->exam_end_at)->format('d-M-Y') }}</small>
            </div>

                <a href="" target="_blank" class="btn d-flex align-items-center text-decoration-none create-admin-zoom-meeting" data-invigilator-id="{{ $slot->exam_slot_invigilator_id }}">
                    <div class="me-4">
                        <i class="fas fa-video fs-4 text-primary"></i>
                    </div>
                </a>
          </div>

        </button>
      </h2>
      <div id="collapseSlot{{ $key }}" class="accordion-collapse collapse show"
           aria-labelledby="headingSlot{{ $key }}" data-bs-parent="#examSlotAccordion{{ $key }}">
        <div class="accordion-body">
          <div class="border rounded">
            <div class="card-datatable table-responsive">
              <table class="datatables-ajax table" data-slot-id="{{ $slot->exam_slot_id }}">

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
        </div>
      </div>
    </div>
  </div>
@endforeach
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
      ajaxUrl = "{{route('examination.index.live.exam')}}";
      
  var getExamMeetingDetails = @json(route('admin.myexams.meet.invigilator.get'));
  var zoomPage = @json(route('admin.myclass.showMeeting'));
  var createZoomMeetingUrl = @json(route('admin.create.zoom.meeting'));
  var checkZoomMeetingUrl = @json(route('admin.check.zoom.meeting'));
</script>
<script>
  $(document).ready(function() {
      // Handle create/join zoom meeting click
      $(document).on('click', '.create-admin-zoom-meeting', function(e) {
          e.preventDefault();
          
          var invigilatorId = $(this).data('invigilator-id');
          var button = $(this);
          var originalContent = button.html();
          
          // Show loading state
          button.prop('disabled', true);
          button.html('<div class="me-4"><i class="fas fa-spinner fa-spin fs-4 text-primary"></i></div><span>Checking Meeting...</span>');
          
          // First check if meeting exists
          checkExistingMeeting(invigilatorId, button, originalContent);
      });

      function checkExistingMeeting(invigilatorId, button, originalContent) {
          $.ajax({
              url: checkZoomMeetingUrl,
              type: 'GET',
              data: {
                  exam_slot_invigilator_id: invigilatorId
              },
              success: function(response) {
                  if (response.success && response.meeting_exists) {
                      // Meeting exists, get meeting details and join
                      getMeetingDetailsAndJoin(invigilatorId, button, originalContent);
                  } else {
                      // Meeting doesn't exist, create new one
                      createNewZoomMeeting(invigilatorId, button, originalContent);
                  }
              },
              error: function(xhr, status, error) {
                  // If check fails, try to create new meeting
                  createNewZoomMeeting(invigilatorId, button, originalContent);
              }
          });
      }

      function createNewZoomMeeting(invigilatorId, button, originalContent) {
          button.html('<div class="me-4"><i class="fas fa-spinner fa-spin fs-4 text-primary"></i></div><span>Creating Meeting...</span>');
          
          $.ajax({
              url: createZoomMeetingUrl,
              type: 'POST',
              data: {
                  exam_slot_invigilator_id: invigilatorId,
                  _token: $('meta[name="csrf-token"]').attr('content')
              },
              success: function(response) {
                  if (response.success) {
                      // After creating meeting, get the details and join
                      getMeetingDetailsAndJoin(invigilatorId, button, originalContent);
                  } else {
                      showErrorMessage(response.message || 'Failed to create meeting');
                      resetButton(button, originalContent);
                  }
              },
              error: function(xhr, status, error) {
                  var errorMessage = 'An error occurred while creating the meeting.';
                  if (xhr.responseJSON && xhr.responseJSON.message) {
                      errorMessage = xhr.responseJSON.message;
                  } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                      errorMessage = Object.values(xhr.responseJSON.errors).join(', ');
                  }
                  showErrorMessage(errorMessage);
                  resetButton(button, originalContent);
              }
          });
      }

      // Simplified function - directly get meeting details and open meeting
      function getMeetingDetailsAndJoin(invigilatorId, button, originalContent) {
          button.html('<div class="me-4"><i class="fas fa-spinner fa-spin fs-4 text-primary"></i></div><span>Preparing Meeting...</span>');
          
          $.ajax({
              url: getExamMeetingDetails,
              type: "POST",
              data: { 
                  exam_slot_invigilator_id: invigilatorId,
                  _token: $('meta[name="csrf-token"]').attr('content')
              },
              success: function(response) {
                  if (response.success && response.meeting_url) {
                      // Open the meeting URL directly - no session dependencies
                      window.open(response.meeting_url, "_blank");
                      showSuccessMessage('Meeting ready! Opening Zoom...');
                      resetButton(button, originalContent);
                  } else {
                      showErrorMessage(response.message || 'Failed to prepare meeting');
                      resetButton(button, originalContent);
                  }
              },
              error: function(xhr, status, error) {
                  console.log("Error preparing meeting:", xhr.responseJSON);
                  var errorMessage = 'Failed to prepare meeting session';
                  if (xhr.responseJSON && xhr.responseJSON.message) {
                      errorMessage = xhr.responseJSON.message;
                  }
                  showErrorMessage(errorMessage);
                  resetButton(button, originalContent);
              }
          });
      }

      function resetButton(button, originalContent) {
          button.prop('disabled', false);
          button.html(originalContent);
          button.removeClass('btn-success').addClass('text-decoration-none');
      }

      function showSuccessMessage(message) {
          if (typeof toastr !== 'undefined') {
              toastr.success(message);
          } else {
              var html = '<div class="alert alert-success alert-dismissible fade show" role="alert">';
              html += '<strong>Success!</strong> ' + message;
              html += '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
              html += '</div>';
              
              $('.content-wrapper').prepend(html);
              setTimeout(function() {
                  $('.alert-success').fadeOut();
              }, 5000);
          }
      }

      function showErrorMessage(message) {
          if (typeof toastr !== 'undefined') {
              toastr.error(message);
          } else {
              var html = '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
              html += '<strong>Error!</strong> ' + message;
              html += '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
              html += '</div>';
              
              $('.content-wrapper').prepend(html);
              setTimeout(function() {
                  $('.alert-danger').fadeOut();
              }, 5000);
          }
      }
  });
</script>
<script src='{{asset(theme."assets/page/examination_live_exam.js?v=".RELEASE_VERSION)}}'></script>
@endsection
