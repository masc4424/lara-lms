@section('title', 'Exam Result View')
@include('theme.head')

<link rel="stylesheet" href="{{ asset(theme . 'assets/vendor/css/rtl/theme-default.css') }}" />

<link rel="stylesheet" href="{{ asset(theme . 'assets/vendor/libs/bs-stepper/bs-stepper.min.css') }}" />
<link rel="stylesheet" href="{{ asset(theme . 'assets/vendor/libs/dropzone/dropzone.min.css') }}" />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />

<style>
  .body{
    font-family: sans-serif;
  }

  .accordion-button {
    color: rgb(1, 1, 1);
    background-color: white;
    font-size: 19px;
    padding-bottom: 1.16488px;
    padding-left: 6.16324px;
    padding-right: 6.16324px;
    padding-top: 1.16488px;
    border-bottom-color: rgb(0, 0, 0);
    border-bottom-left-radius: 0.563113px;
    border-bottom-right-radius: 0.563113px;
    font-weight: 401.25;
    border-bottom-width: 0px;
    border-left-color: rgb(0, 0, 0);
    border-left-width: 0px;
    border-right-color: rgb(0, 0, 0);
    border-right-width: 0px;
    border-top-color: rgb(0, 0, 0);
    border-top-left-radius: 0.563113px;
    border-top-right-radius: 0.563113px;
    border-top-width: 0px;
  }

  .accordion-button:not(.collapsed) {
    background-color: white;
    font-weight: 100;
    font-size:19px;
  }

  .accordion-item {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-shadow: 0 0.125rem 0.25rem rgba(165, 163, 174, 0.3);
  }

  .accordion-body {
    background-color: #fff;
  }

  .table thead th {
    background-color: white;
    font-weight: 100;
    font-size:12px;
  }

  .accordion-toggle-icon {
    display: inline-block;
    transition: transform 0.3s ease;
    font-size: 1.2rem;
  }

  /* Rotate › to point down when expanded */
  .accordion-button[aria-expanded="true"] .accordion-toggle-icon {
    transform: rotate(90deg);  /* › → down */
  }

  /* Keep › default when collapsed */
  .accordion-button[aria-expanded="false"] .accordion-toggle-icon {
    transform: rotate(0deg); /* › → right */
  }

  .btn-instruction:hover,
  .btn-instruction:focus,
  .btn-instruction:active {
    background-color: none !important;
  }

  .btn-instruction i {
    pointer-events: none;
  }

</style>

<section class="exam-instruction pb-3" id="exam_instruction">
  <div class="bg-white">
    <div class="card">
      <div class="card-header bg-white border-0 mb-3">
        <div class="row">
          <div class="col-md-3">
            <div class="logo">
              @php
              $setting = App\Setting::first();
              @endphp
              <img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card-body border rounded mx-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span>Exam Details</span>
      <span class="text-muted" style="font-size: 14px;">{{ now()->format('h:i A') }}</span>
    </div>
    <hr>
    <div class="row justify-content-center">
      <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Student Name</div>
        <div class="fw-semibold">{{$exam_and_userdetails->full_name}}</div>      
      </div>
      
      <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Exam</div>
        <div class="fw-semibold">{{$exam_and_userdetails->exam_name}}</div> 
      </div>
      
      <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Subjects</div>
        <div class="fw-semibold">{{$exam_and_userdetails->title}}</div>    
      </div>

      <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Start Time</div>
        <div class="fw-semibold">{{ \Carbon\Carbon::parse($exam_and_userdetails->start_time)->format('d-m-Y h:i A') }}</div>  
      </div>
      
      <div class="col-md-2 mb-4">
        <div class="text-muted small">Duration</div>
        <div class="fw-semibold">
          @php
            echo !empty($exam_and_userdetails->duration) ? (int)$exam_and_userdetails->duration.' Mins' : '--';
          @endphp
        </div>    
      </div>

     {{-- <div class="col-md-2 mb-4">
        <div class="text-muted small">Complete Answer Sheet</div>
        <div class="fw-semibold">
          @if(isset($consolidated_file_data) && $consolidated_file_data['exists'])
            <a href="{{ $consolidated_file_data['download_url'] }}" 
               class="btn btn-primary btn-sm py-1 px-2"
               download="{{ $consolidated_file_data['file_name'] }}"
               target="_blank"
               title="Download Complete Answer Sheet">
              <i class="fa fa-download"></i> <small> Download All</small>
            </a>
          @else
            <span class="text-muted small">Not Available</span>
          @endif
        </div>    
      </div>
    </div> --}}
  </div>

  </div>

  <!-- PDF Viewer Section -->
  @if(isset($consolidated_file_data) && $consolidated_file_data['exists'])
  <div class="card-body border rounded mx-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span>Complete Answer Sheet</span>
    </div>
    <hr>
    <div class="pdf-viewer-container">
        <object data="{{ $consolidated_file_data['download_url'] }}" 
                type="application/pdf" 
                width="100%" 
                height="600px">
            <embed src="{{ $consolidated_file_data['download_url'] }}" 
                  type="application/pdf" 
                  width="100%" 
                  height="600px" />
            <p>PDF cannot be displayed. <a href="{{ $consolidated_file_data['download_url'] }}" target="_blank">Download instead</a></p>
        </object>
    </div>
  </div>
  @else
  <div class="card-body border rounded mx-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span>Complete Answer Sheet</span>
    </div>
    <hr>
    <div class="text-center text-muted py-4">
      <i class="fa fa-file-pdf-o fa-3x mb-3 text-muted"></i>
      <p>No answer sheet available</p>
    </div>
  </div>
  @endif


  @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
      <div class="alert alert-danger">
          {{ session('error') }}
      </div>
  @endif

  <div class="card-body border rounded mx-3 d-none">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <div class="text-muted fw-semibold">Download Answer Sheets</div>
        <small class="text-muted">Click on the download button to get the answer sheet for each section</small>
      </div>
    </div>

    <div id="accordionPayment" class="accordion">
      @if(isset($examination_group) && $examination_group->count() > 0)
        @foreach($examination_group as $key => $examination_group_val)
        @php
          $key++;
          $groupId = $examination_group_val->examination_configuration_details_id;
        @endphp
          <div class="card accordion-item border rounded mb-3 shadow-sm">
            <h2 class="accordion-header mb-0" id="heading-{{ $groupId }}">
              <button
                class="accordion-button collapsed accordion-button d-flex justify-content-between align-items-center w-100 p-3"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#accordionPayment-{{$groupId}}"
                aria-expanded="false"
                aria-controls="accordionPayment-{{$groupId}}">
                <span class="fw-semibold">{{ $examination_group_val->group_name }}</span>
             
                <span class="accordion-toggle-icon ms-auto">&#8250;</span>
              </button>
            </h2>

            <div id="accordionPayment-{{$groupId}}" class="accordion-collapse collapse @if($key == 1) show @endif" aria-labelledby="heading-{{ $groupId }}" data-bs-parent="#accordionPayment">
              <div class="accordion-body px-4">
                <div class="text-center py-1">
                  <h5 class="mb-3">{{ $examination_group_val->group_name }} Answer Sheet</h5>
                  
                  @if(!empty($examination_group_val->download_url))
                  
                    <a href="{{ $examination_group_val->download_url }}" 
                       class="btn btn-primary btn-sm py-2 mb-2"
                       download="{{ $examination_group_val->file_name }}"
                       target="_blank">
                      <i class="fa fa-download px-2"></i><small>Download {{ $examination_group_val->file_name }}</small>
                    </a>
                  @else
                    <p class="text-muted mb-4">No answer sheet available for this section</p>
                
                  @endif
                </div>
              </div>
            </div>
          </div>
        @endforeach
      @else
        <div class="card border rounded mb-3 shadow-sm">
          <div class="card-body text-center py-5">
            <h5 class="mb-3">No Answer Sheets Found</h5>
            <p class="text-muted">There are no answer sheets available for this exam.</p>
          </div>
        </div>
      @endif
    </div>
  </div>
</section>
@include('theme.scripts')
<script>
  var getResultViewRow = "{{ route('teacher.answer_sheet.answersheetGetResultViewRow') }}";
</script>
<script src='{{asset(theme."assets/page/result_view.js")}}'></script>
<script src="{{ asset(theme . 'assets/vendor/js/bootstrap.js') }}"></script>
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js")}}'></script>
<script>
  var INSTRUCT_PAGE_AJAX_INTERVAL = '{{INSTRUCT_PAGE_AJAX_INTERVAL}}';
  var ASSIGN_ID = '{{$assign_exam_student_id}}';
  $(document).on('change', '.file-input', function () {
    const fileInput = $(this);
    const removeBtn = fileInput.siblings('.remove-file');
    
    if (fileInput.val()) {
      removeBtn.show();
    } else {
      removeBtn.hide();
    }
  });

  $(document).on('click', '.remove-file', function () {
    const fileInput = $(this).siblings('.file-input');
    fileInput.val('');
    $(this).hide();
  });

  $(document).on('change', '.file-input', function () {
    const allowedExtensions = ['pdf', 'docx', 'jpg', 'jpeg', 'png'];

    const files = this.files;
    if (files.length > 0) {
      for (let i = 0; i < files.length; i++) {
        const fileName = files[i].name;
        const fileExtension = fileName.split('.').pop().toLowerCase();

        if (!allowedExtensions.includes(fileExtension)) {
         // alert('Unsupported file type: ' + fileName);
          Swal.fire({
              title: 'Warning',
              html:  ('Unsupported file type: ' + fileName + '<br />Only support file type is: ' + allowedExtensions),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          $(this).val(''); // Clear the invalid file
          return;
        }
      }
    }
  });
  function startTimer() {
    var fulltime = $('#ins_timer').html();
    var timer = fulltime.split(':');
    var minutes = parseInt(timer[0],10);
    var seconds = parseInt(timer[1],10);
    var remainingSeconds = (minutes * 60) + seconds;
    var interval = setInterval(function() {
      if (remainingSeconds <= 0) {
        answerSheetTimeSave();
        $('#ins_timer').html("0:00");
        clearInterval(interval);
        $('#formAuthentication').submit();
      }
      if(remainingSeconds%INSTRUCT_PAGE_AJAX_INTERVAL==0) {
        answerSheetTimeSave();
      }
      $('#ins_timer').html(formatTime(remainingSeconds));
      remainingSeconds--;
    }, 1000);
  }

  function formatTime(totalSeconds) {
    var minutes = Math.floor(totalSeconds/60);
    var seconds = totalSeconds % 60;
        seconds = (seconds<10) ? '0'+seconds : seconds;
    return minutes+':'+seconds;
  }

  function answerSheetTimeSave() {
    $.ajax({
      url: APP_URL+'/answer_sheet/answer-sheet-timer-save/'+ASSIGN_ID,
      headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
      type: 'POST',
      success: function (data) {
        
      },
      error: function(xhr) {// if error occured
        if (xhr.status === 429) {
          Swal.fire({title: 'Warning!',text: "Server has not responding. Please contact to your Administrator or try again later.",icon: 'warning',confirmButtonText: 'Ok',allowOutsideClick: false,allowEscapeKey: false});
        }
      },
    })
  }
  $(document).ready(function() {
    startTimer();
  });
</script>

   

@include('theme.bottom')
