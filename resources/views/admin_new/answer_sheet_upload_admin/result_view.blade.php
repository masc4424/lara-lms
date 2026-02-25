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

  .accordion-button[aria-expanded="true"] .accordion-toggle-icon {
    transform: rotate(90deg);
  }

  .accordion-button[aria-expanded="false"] .accordion-toggle-icon {
    transform: rotate(0deg);
  }

  .btn-instruction:hover,
  .btn-instruction:focus,
  .btn-instruction:active {
    background-color: none !important;
  }

  .btn-instruction i {
    pointer-events: none;
  }

  .pdf-controls {
    display: flex;
    gap: 10px;
    margin-top: 10px;
  }

  .pdf-controls .btn {
    padding: 5px 15px;
    font-size: 14px;
  }

  .pdf-info {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    margin-top: 10px;
    display: none;
  }
</style>

<form id="formAuthentication" class="mb-3" action="{{ route('admin.answer_sheet.answersheet_view',$assign_exam_student_id) }}" enctype="multipart/form-data" method="POST">
  @csrf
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
    </div>
  </div>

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

  <div class="card-body border rounded mx-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <div class="text-muted fw-semibold">Upload Answer sheet</div>
      </div>
      <div class="text-muted" style="font-size: 14px;">
        <small class="text-muted">Do you want to upload your Answer sheet image in section wise :</small>
        <input type="checkbox" id="individual_img_check" name="individual_img_check" value="y">
      </div>
    </div>  
  </div>
  
  <div class="card-body border rounded mx-3 mt-2" id="pdf_upload">
    <div class="justify-content-between align-items-center mb-2">
      <small class="text-muted"><b>Upload Answer sheet in PDF</b> <strong>( Max file size: 100 MB )</strong></small>
      <input type="file" id="pdf_file" name="pdf_file" class="form-control form-control-sm" accept=".pdf" />
      
      <div id="pdf_info" class="pdf-info">
        <div class="d-flex justify-content-between align-items-center">
          <span id="pdf_file_name"></span>
          <span id="pdf_file_size" class="text-muted"></span>
        </div>
      </div>
      
      <div class="pdf-controls">
        <button type="button" id="show_pdf_btn" class="btn btn-sm btn-outline-primary" style="display: none;">
          <i class="fa fa-eye me-1"></i> View PDF
        </button>
        <button type="button" id="hide_pdf_btn" class="btn btn-sm btn-outline-secondary" style="display: none;">
          <i class="fa fa-eye-slash me-1"></i> Hide PDF
        </button>
        <button type="button" id="remove_pdf_btn" class="btn btn-sm btn-outline-danger" style="display: none;">
          <i class="fa fa-trash me-1"></i> Remove PDF
        </button>
      </div>
      
      <iframe id="pdf_iframe" style="width: 100%; height: 500px; display: none; margin-top: 15px; border: 1px solid #ddd; border-radius: 5px;" frameborder="0"></iframe>
    </div>
  </div>

  <div class="card-body border rounded mx-3 mt-2 d-none" id="individual_image_upload">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div></div>
      <div class="text-muted" style="font-size: 14px;"></div>
    </div>

    <div id="accordionPayment" class="accordion">
      @if(isset($examination_group))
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
                <div class="d-flex gap-2 justify-content-end mb-3">
                  <a class="btn btn-instruction btn-primary mx-2" id="add_qua_{{ $groupId }}">
                    <i class="fa fa-plus text-white"></i>
                  </a>
                  <a class="btn btn-instruction btn-danger text-white" id="rem_qua_{{ $groupId }}" disabled>
                    <i class="fa fa-trash"></i>
                  </a>
                </div>

                <input type="hidden" value="1" id="i_{{ $groupId }}">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dynamic_table_{{ $groupId }}">
                    <thead class="table-light">
                      <tr class="text-center">
                        <th>SL NO</th>
                        <th>UPLOAD DOCUMENT</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td class="text-center">1
                          <input type="hidden" name="document_order[{{$groupId}}][]" class="form-control form-control-sm file-input" value="1" />
                        </td>
                        <td>
                          <div class="d-flex justify-content-between input-group file-upload-wrapper">
                            <input type="file" name="file[{{$groupId}}][]" class="form-control form-control-sm file-input" />
                            <button type="button" class="btn btn-instruction btn-sm remove-file" title="Remove file" style="display: none;">
                              <i class="fa fa-times"></i>
                            </button>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      @endif
    </div>
  </div>
</section>

<div class="d-flex justify-content-between mb-2 me-4 mt-2 pl-3">
  <a href="{{route('examination.index.live.exam')}}" class="btn btn-primary mb-4 py-2">Back</a>
  <button class="btn btn-primary mb-4 mx-3 py-2" type="submit">Upload & Submit</button>
</div>
</form>

@include('theme.scripts')
<script>
  var getResultViewRow = "{{ route('admin.answer_sheet.answersheetGetResultViewRow') }}";
  var INSTRUCT_PAGE_AJAX_INTERVAL = '{{INSTRUCT_PAGE_AJAX_INTERVAL}}';
  var ASSIGN_ID = '{{$assign_exam_student_id}}';
  var pdfUrl = null;
  var currentPdfFile = null;
</script>
<script src='{{asset(theme."assets/page/result_view.js")}}'></script>
<script src="{{ asset(theme . 'assets/vendor/js/bootstrap.js') }}"></script>
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js")}}'></script>
<script>
  // File input handling for individual images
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
    const allowedExtensions = ['jpg', 'jpeg', 'png'];
    const files = this.files;
    
    if (files.length > 0) {
      for (let i = 0; i < files.length; i++) {
        const fileName = files[i].name;
        const fileExtension = fileName.split('.').pop().toLowerCase();

        if (!allowedExtensions.includes(fileExtension)) {
          Swal.fire({
            title: 'Warning',
            html: 'Unsupported file type: ' + fileName + '<br />Only support file type is: ' + allowedExtensions.join(', '),
            icon: 'warning',
            customClass: { confirmButton: 'btn btn-primary' },
            buttonsStyling: false
          });
          $(this).val('');
          return;
        }
      }
    }
  });

  // PDF upload handling with auto-show
  $(document).on('change', '#pdf_file', function () {
    const allowedExtensions = ['pdf'];
    const maxSizeMB = 100;
    
    // Reset previous PDF
    $('#pdf_iframe').hide().attr('src', '');
    $('#show_pdf_btn').hide();
    $('#hide_pdf_btn').hide();
    $('#remove_pdf_btn').hide();
    $('#pdf_info').hide();
    pdfUrl = null;
    currentPdfFile = null;

    if (this.files.length > 0) {
      const file = this.files[0];
      const fileName = file.name;
      const fileExtension = fileName.split('.').pop().toLowerCase();
      const fileSizeMB = file.size / (1024 * 1024);

      // Validate file type
      if (!allowedExtensions.includes(fileExtension)) {
        Swal.fire({
          title: 'Warning',
          html: 'Unsupported file type: ' + fileName + '<br />Only PDF files are allowed.',
          icon: 'warning',
          customClass: { confirmButton: 'btn btn-primary' },
          buttonsStyling: false
        });
        $(this).val('');
        return;
      }

      // Validate file size
      if (fileSizeMB > maxSizeMB) {
        Swal.fire({
          title: 'File Too Large',
          html: `File <strong>${fileName}</strong> is ${fileSizeMB.toFixed(2)} MB<br>Maximum allowed size is ${maxSizeMB} MB.`,
          icon: 'warning',
          customClass: { confirmButton: 'btn btn-primary' },
          buttonsStyling: false
        });
        $(this).val('');
        return;
      }

      // Store file reference and create URL
      currentPdfFile = file;
      pdfUrl = URL.createObjectURL(file);
      
      // Show file info
      $('#pdf_file_name').text(fileName);
      $('#pdf_file_size').text(`(${fileSizeMB.toFixed(2)} MB)`);
      $('#pdf_info').show();
      
      // Show control buttons
      $('#show_pdf_btn').show();
      $('#remove_pdf_btn').show();
      
      // Auto-show the PDF
      showPdfPreview();
      
      // Show success message
      Swal.fire({
        title: 'PDF Uploaded Successfully',
        text: 'Your PDF is now being displayed below.',
        icon: 'success',
        timer: 2000,
        showConfirmButton: false
      });
    }
  });

  // Show PDF preview
  $('#show_pdf_btn').on('click', function() {
    showPdfPreview();
  });

  // Hide PDF preview
  $('#hide_pdf_btn').on('click', function() {
    $('#pdf_iframe').hide();
    $('#show_pdf_btn').show();
    $('#hide_pdf_btn').hide();
  });

  // Remove PDF
  $('#remove_pdf_btn').on('click', function() {
    Swal.fire({
      title: 'Remove PDF?',
      text: 'Are you sure you want to remove this PDF file?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, remove it',
      cancelButtonText: 'Cancel',
      customClass: {
        confirmButton: 'btn btn-danger',
        cancelButton: 'btn btn-secondary'
      },
      buttonsStyling: false
    }).then((result) => {
      if (result.isConfirmed) {
        // Clean up URL object to prevent memory leaks
        if (pdfUrl) {
          URL.revokeObjectURL(pdfUrl);
          pdfUrl = null;
        }
        
        // Reset all elements
        $('#pdf_file').val('');
        $('#pdf_iframe').hide().attr('src', '');
        $('#show_pdf_btn').hide();
        $('#hide_pdf_btn').hide();
        $('#remove_pdf_btn').hide();
        $('#pdf_info').hide();
        currentPdfFile = null;
        
        Swal.fire({
          title: 'Removed!',
          text: 'PDF file has been removed.',
          icon: 'success',
          timer: 1500,
          showConfirmButton: false
        });
      }
    });
  });

  // Function to show PDF preview
  function showPdfPreview() {
    if (pdfUrl) {
      $('#pdf_iframe')
        .attr('src', pdfUrl + '#toolbar=1&view=fitH')
        .show();
      $('#show_pdf_btn').hide();
      $('#hide_pdf_btn').show();
      $('#remove_pdf_btn').show();
    } else {
      Swal.fire({
        title: 'No PDF Selected',
        text: 'Please select a PDF file first.',
        icon: 'info',
        customClass: { confirmButton: 'btn btn-primary' },
        buttonsStyling: false
      });
    }
  }

  // Toggle between PDF and individual image upload
  $('#individual_img_check').click(function() {
    if ($(this).is(':checked')) {      
      $('#individual_image_upload').removeClass('d-none');
      $('#pdf_upload').addClass('d-none');
      
      // Clean up PDF if switching away
      if (pdfUrl) {
        URL.revokeObjectURL(pdfUrl);
        pdfUrl = null;
      }
      $('#pdf_iframe').hide().attr('src', '');
    } else {
      $('#individual_image_upload').addClass('d-none');
      $('#pdf_upload').removeClass('d-none');
    }
  });

  // Timer functions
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
        // Timer saved successfully
      },
      error: function(xhr) {
        if (xhr.status === 429) {
          Swal.fire({
            title: 'Warning!',
            text: "Server has not responding. Please contact to your Administrator or try again later.",
            icon: 'warning',
            confirmButtonText: 'Ok',
            allowOutsideClick: false,
            allowEscapeKey: false
          });
        }
      },
    })
  }

  // Clean up URL object when leaving page
  $(window).on('beforeunload', function() {
    if (pdfUrl) {
      URL.revokeObjectURL(pdfUrl);
    }
  });

  // Initialize when document is ready
  $(document).ready(function() {
    // Start timer if exists
    if ($('#ins_timer').length) {
      startTimer();
    }
  });
</script>

@include('theme.bottom')