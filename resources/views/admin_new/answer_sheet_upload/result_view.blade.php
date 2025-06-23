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
  .form-check .form-check-input {
      width: 15px;
      height: 23px;
    }

</style>



<form id="formAuthentication" class="mb-3" action="{{ route('answer_sheet.answersheet_view',$assign_exam_student_id) }}" enctype="multipart/form-data" method="POST">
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

      {{-- <div class="col-6 col-md-2 mb-4">
        <div class="text-muted small">Invigilator</div>
        <img src="{{ asset('images/default/user.jpg') }}" alt="Anita Singh" class="rounded-circle" width="24" height="24">
        <span class="fw-semibold">Anita Singh</span>
      </div> --}}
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
        <small class="text-muted">Time Left to Upload Answer sheet</small>
      </div>
      <div class="text-muted" style="font-size: 14px;">
        <i class="fa fa-clock me-1"></i> <span id="ins_timer">{{$ins_duration}}</span>
        <br />
       {{-- <small class="text-muted">Do you want to upload your Answer sheet image in section wise :</small>
        <input type="checkbox" id="individual_img_check" name="individual_img_check" value="y"> --}}
      </div>
    </div>  

  </div>
  
 {{-- <div class="card-body border rounded mx-3 mt-2" id="pdf_upload">
    <div class="justify-content-between align-items-center mb-2">
            <small class="text-muted"><b>Upload Answer sheet in PDF</b> <strong>( Max file size: 100 MB )</strong></small>
             <input type="file" id="pdf_file" name="pdf_file" class="form-control form-control-sm" />

             <a class="view_pdf display-none text-secondary font-weight-normal" href="javascript:void(0)">Click here to <b>view</b> the uploaded answer sheet.</a>
             <iframe id="pdf_iframe" style="width: 100%; height: 500px; display: none;" frameborder="0"></iframe>
    </div>
  </div> --}}

  <div class="card-body border rounded mx-3 mt-2" id="pdf_upload">
    <div class="row">
      <div class="col-12">
        <div class="card border-0 bg-light">
          <div class="card-header text-white d-flex align-items-center">
            <h6 class="mb-0 fw-semibold">Upload Answer Sheet in PDF Format</h6>
          </div>
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-md-8">
                <div class="mb-3">
                  <label for="pdf_file" class="form-label fw-semibold text-dark">
                    <i class="fas fa-upload me-1"></i>
                    Select PDF File
                  </label>
                  <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                      <i class="fas fa-file-pdf text-danger"></i>
                    </span>
                    <input type="file" 
                          id="pdf_file" 
                          name="pdf_file" 
                          class="form-control border-start-0 ps-0"
                          accept=".pdf"
                          style="border-left: none !important;" />
                  </div>
                  <div class="form-text text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    Only PDF files are accepted. Maximum file size: <strong>100 MB</strong>
                  </div>
                </div>
              </div>
              <div class="col-md-4 text-center">
                <div class="upload-status border border-2 border-dashed p-4 rounded bg-light" id="drop_zone" style="cursor: pointer; transition: all 0.3s ease;">
                  <div class="d-flex flex-column align-items-center">
                    <div class="upload-icon mb-2">
                      <i class="fas fa-cloud-upload-alt text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <small class="text-muted">Drag & drop or click to select</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- File Info Section -->
            <div class="mt-3 d-none" id="file_info">
              <div class="alert alert-info d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                  <i class="fas fa-file-pdf text-danger me-2" style="font-size: 1.5rem;"></i>
                  <div>
                    <h6 class="mb-0" id="file_name">filename.pdf</h6>
                    <small class="text-muted" id="file_size">0 MB</small>
                  </div>
                </div>
                <button type="button" class="border-0 btn btn-outline-danger btn-sm" id="remove_file">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>

            <!-- File Preview Section -->
            <div class="mt-4">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 text-dark">
                  <i class="fas fa-eye me-1"></i>
                  File Preview
                </h6>
              </div>
              
              <div class="pdf-preview-container">
                <iframe id="pdf_iframe" 
                        class="w-100 border rounded shadow-sm" 
                        style="height: 500px; display: none;" 
                        frameborder="0">
                </iframe>
                
                <!-- Default preview placeholder -->
                <div id="pdf_placeholder" class="text-center py-5 border rounded bg-light">
                  <i class="fas fa-file-pdf text-muted mb-3 mx-2" style="font-size: 3rem;"></i>
                  <h6 class="text-muted">No PDF selected</h6>
                  <p class="text-muted mb-0">Upload a PDF file to see the preview here</p>
                </div>
              </div>
            </div>
            
            <!-- Progress Bar -->
            <div class="mt-3 d-none" id="upload_progress">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted">Processing...</small>
                <small class="text-muted" id="progress_percent">0%</small>
              </div>
              <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" 
                    role="progressbar" 
                    style="width: 0%" 
                    id="progress_bar"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  


  <div class="card-body border rounded mx-3 mt-2 d-none" id="individual_image_upload">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        {{--<div class="text-muted fw-semibold">Upload Answer sheet</div>
        <small class="text-muted">Time Left to Upload Answer sheet</small>!--}}
      </div>
      <div class="text-muted" style="font-size: 14px;">
       {{-- <i class="fa fa-clock me-1"></i> <span id="ins_timer">{{$ins_duration}}</span> !--}}
      </div>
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
                        {{-- <th>ACTION</th> --}}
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
                        {{-- <td class="text-center">
                          <button type="button" class="btn btn-sm btn-primary">
                            <i class="fa fa-eye"></i>
                          </button>
                        </td> --}}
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
  <a href="{{route('myexams.show')}}" class="btn btn-primary mb-4 py-2">Back</a>
  <button class="btn btn-primary mb-4 mx-3 py-2" type="submit">Upload & Submit</button>
</div>

<div class="card-body py-2">
    <div class="row">
      <div class="col-12">
        <div class="p-2 bg-white">
          <div class="d-flex align-items-center">
            <div class="form-check m-0">
              <input type="checkbox" id="individual_img_check" name="individual_img_check" value="y" class="form-check-input">
              <label class="form-check-label text-muted small ms-2" for="individual_img_check">
                <i class="fas fa-images me-1"></i>
                <small>
                    If you are unable to generate PDF then please select the checkbox
                </small>
              </label>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
@include('theme.scripts')
<script>
  var getResultViewRow = "{{ route('answer_sheet.answersheetGetResultViewRow') }}";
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
    const allowedExtensions = ['jpg', 'jpeg', 'png'];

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


$('#individual_img_check').click(function() {
    if ($(this).is(':checked')) {      
       $('#individual_image_upload').removeClass('d-none');
       $('#pdf_upload').addClass('d-none');
       $('#pdf_iframe').hide().attr('src', '');
    } else {
       $('#individual_image_upload').addClass('d-none');
       $('#pdf_upload').removeClass('d-none');

    }
});
// let pdfUrl = null;
// $(document).on('change', '#pdf_file', function () {
//     const allowedExtensions = ['pdf'];
//     //$('#pdf_iframe').hide().attr('src', '');
//     pdfUrl = null;

//     const maxSizeMB = 100;

//     const files = this.files;
//     if (files.length > 0) {
//       for (let i = 0; i < files.length; i++) {
//         const file = files[i];
//         const fileName = files[i].name;
//         const fileExtension = fileName.split('.').pop().toLowerCase();
//         const fileSizeMB = file.size / (1024 * 1024);

//         if (!allowedExtensions.includes(fileExtension)) {
//          // alert('Unsupported file type: ' + fileName);
//           Swal.fire({
//               title: 'Warning',
//               html:  ('Unsupported file type: ' + fileName + '<br />Only support file type is: ' + allowedExtensions),
//               icon: 'warning',
//               customClass: {
//                 confirmButton: 'btn btn-primary'
//               },
//               buttonsStyling: false
//             });
//           $(this).val(''); // Clear the invalid file
//           return;
//         }
//        // Check file size
//           if (fileSizeMB > maxSizeMB) {
//             Swal.fire({
//               title: 'File Too Large',
//               html: `File <strong>${fileName}</strong> is ${(fileSizeMB).toFixed(2)} MB<br>Maximum allowed size is ${maxSizeMB} MB.`,
//               icon: 'warning',
//               customClass: {
//                 confirmButton: 'btn btn-primary'
//               },
//               buttonsStyling: false
//             });
//             $(this).val(''); // Clear the oversized file
//             return;
//           }
//           $('.view_pdf').show();
//           $('#pdf_iframe').hide().attr('src', '');
//           pdfUrl = URL.createObjectURL(file);
//         }
//     }
//   });

let pdfUrl = null;

$(document).on('change', '#pdf_file', function () {
    const allowedExtensions = ['pdf'];
    const maxSizeMB = 100;
    const files = this.files;
    
    // Reset iframe and URL
    $('#pdf_iframe').hide().attr('src', '');
    $('#pdf_placeholder').show();
    if (pdfUrl) {
        URL.revokeObjectURL(pdfUrl);
        pdfUrl = null;
    }

    if (files.length > 0) {
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const fileName = file.name;
            const fileExtension = fileName.split('.').pop().toLowerCase();
            const fileSizeMB = file.size / (1024 * 1024);

            // Check file type
            if (!allowedExtensions.includes(fileExtension)) {
                Swal.fire({
                    title: 'Warning',
                    html: ('Unsupported file type: ' + fileName + '<br />Only support file type is: ' + allowedExtensions),
                    icon: 'warning',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    },
                    buttonsStyling: false
                });
                $(this).val('');
                return;
            }

            // Check file size
            if (fileSizeMB > maxSizeMB) {
                Swal.fire({
                    title: 'File Too Large',
                    html: `File <strong>${fileName}</strong> is ${(fileSizeMB).toFixed(2)} MB<br>Maximum allowed size is ${maxSizeMB} MB.`,
                    icon: 'warning',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    },
                    buttonsStyling: false
                });
                $(this).val('');
                return;
            }

            // File is valid - create URL and show PDF immediately
            pdfUrl = URL.createObjectURL(file);
            $('#pdf_placeholder').hide();
            $('#pdf_iframe').attr('src', pdfUrl).show();
        }
    }
});
 
  
$('.view_pdf').on('click', function(e) {
    e.preventDefault();
    $('#pdf_iframe').hide().attr('src', '');
    if (typeof pdfUrl !== 'undefined' && pdfUrl) {
      $(this).hide();
      $('#pdf_iframe').attr('src', pdfUrl).show();
    } else {
        Swal.fire({
            title: 'No PDF Selected',
            text: 'Please select a PDF file before clicking "View".',
            icon: 'info',
            customClass: {
                confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
        });
    }
});
$(document).ready(function() {
    const fileInput = $('#pdf_file');
    const dropZone = $('#drop_zone');
    const fileInfo = $('#file_info');
    
    // Drop zone click event
    dropZone.on('click', function() {
        fileInput.click();
    });
    
    // Drag and drop events
    dropZone.on('dragover dragenter', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('bg-light border-secondary').addClass('bg-primary bg-opacity-10 border-primary');
    });
    
    dropZone.on('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('bg-primary bg-opacity-10 border-primary').addClass('bg-light border-secondary');
    });
    
    dropZone.on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('bg-primary bg-opacity-10 border-primary').addClass('bg-light border-secondary');
        
        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            fileInput[0].files = dt.files;
            fileInput.trigger('change');
        }
    });
    
    // Remove file button
    $('#remove_file').on('click', function() {
        fileInput.val('');
        fileInfo.addClass('d-none');
        $('#pdf_iframe').hide().attr('src', '');
        $('#pdf_placeholder').show();
        if (typeof pdfUrl !== 'undefined' && pdfUrl) {
            URL.revokeObjectURL(pdfUrl);
            pdfUrl = null;
        }
    });
    
    // Update file info when file is selected
    fileInput.on('change', function() {
        const files = this.files;
        if (files.length > 0) {
            const file = files[0];
            const fileName = file.name;
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            
            $('#file_name').text(fileName);
            $('#file_size').text(fileSizeMB + ' MB');
            fileInfo.removeClass('d-none');
        }
    });
    
    // Prevent default drag behaviors
    $(document).on('dragover drop', function(e) {
        e.preventDefault();
    });
});
</script>

   

@include('theme.bottom')
