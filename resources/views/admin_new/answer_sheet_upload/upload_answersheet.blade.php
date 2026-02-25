@section('title', 'Upload File')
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
    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border: 1px solid rgba(0, 0, 0, 0.125);
    }
    .card-header {
        background-color: rgba(0, 0, 0, 0.03);
        border-bottom: 1px solid rgba(0, 0, 0, 0.125);
    }
    .border-end {
        border-right: 1px solid rgba(0, 0, 0, 0.125) !important;
    }
    .badge {
        font-size: 0.75em;
    }
    .btn-primary {
        background-color: #696cff;
        border-color: #696cff;
    }
    .btn-primary:hover {
        background-color: #5f61e6;
        border-color: #5f61e6;
    }
    .text-primary {
        color: #696cff !important;
    }
    .bg-label-info {
        background-color: rgba(105, 108, 255, 0.16) !important;
        color: #696cff !important;
    }
    .bg-label-warning {
        background-color: rgba(255, 171, 0, 0.16) !important;
        color: #ffab00 !important;
    }
    .bg-label-danger {
        background-color: rgba(234, 84, 85, 0.16) !important;
        color: #ea5455 !important;
    }
    .bg-success {
        background-color: #28c76f !important;
    }
    #pdfPreviewContainer {
        transition: all 0.3s ease;
    }
    .upload-area {
        border: 2px dashed #d1d5db;
        border-radius: 0.5rem;
        padding: 1.5rem;
        text-align: center;
        background-color: #f9fafb;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .upload-area:hover {
        border-color: #696cff;
        background-color: #f0f2ff;
    }
    .upload-area.dragover {
        border-color: #696cff;
        background-color: #e6e9ff;
    }
    .file-input {
        display: none;
    }
    .selected-file-card {
        border-left: 4px solid #696cff;
        transition: all 0.3s ease;
    }
    .already-uploaded-card {
        border-left: 4px solid #28c76f;
    }
</style>
</head>
<body>
    <div class="container-fluid">
        <div class="row justify-content-center mt-5">
            <div class="col-xl-10 col-lg-11 col-md-12">
                <!-- Combined Information Card -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <h4 class="mb-0">Exam Answer Sheet Upload</h4>
                        <div class="d-flex gap-2 align-items-center flex-wrap">
                            <span class="badge bg-label-info">
                                <i class="bi bi-calendar-x me-1"></i>
                                {{ Carbon\Carbon::parse($exam_link->token_expire_at)->format('d M Y, h:i A') }}
                            </span>
                            <span class="badge bg-label-warning" id="countdownBadge">
                                <i class="bi bi-clock me-1"></i>
                                <span id="countdown">Calculating...</span>
                            </span>
                            @if($exam_link->is_active == 'y')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-label-danger">Inactive</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Student Details Column -->
                            <div class="col-md-3 border-end">
                                <h6 class="text-primary mb-3">Student Details:</h6>
                                <div class="mb-2">
                                    <strong>{{ trim(($student->fname ?? '') . ' ' . ($student->mname ?? '') . ' ' . ($student->lname ?? '')) ?: 'N/A' }}</strong>
                                </div>
                                <div class="text-muted small mb-1">
                                    {{ $student->email ?? 'N/A' }}
                                </div>
                                <div class="text-muted small">
                                    {{ $student->identification_number ?? 'N/A' }}
                                </div>
                            </div>

                            <!-- Exam Name Column -->
                            <div class="col-md-3 border-end">
                                <h6 class="text-primary mb-3">Exam Name:</h6>
                                <div class="mb-2">
                                    <strong>{{ $examination->name ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <!-- Duration Column -->
                            <div class="col-md-2 border-end">
                                <h6 class="text-primary mb-3">Duration:</h6>
                                <div class="mb-2">
                                    <strong>{{ $examination->duration ?? $examination->exam_duration ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <!-- Start to End Column -->
                            <div class="col-md-4">
                                <h6 class="text-primary mb-3">Start to End:</h6>
                                <div class="mb-1">
                                    <strong>{{ $examination->exam_start_at ? Carbon\Carbon::parse($examination->exam_start_at)->format('Y-m-d') : 'N/A' }}</strong>
                                    <span class="text-muted">to</span>
                                    <strong>{{ $examination->exam_end_at ? Carbon\Carbon::parse($examination->exam_end_at)->format('Y-m-d') : 'N/A' }}</strong>
                                </div>
                                <div class="text-muted small">
                                    {{ $examination->exam_start_at ? Carbon\Carbon::parse($examination->exam_start_at)->format('h:i A') : 'N/A' }}
                                    <span class="mx-2">-</span>
                                    {{ $examination->exam_end_at ? Carbon\Carbon::parse($examination->exam_end_at)->format('h:i A') : 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Check if already uploaded -->
                @if($exam_link->is_submitted_exam == 'y' || ($assign_exam_student && $assign_exam_student->is_answer_sheet_upload == 'y'))
                    <!-- Already Uploaded Message -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Upload Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="already-uploaded-card d-flex align-items-center justify-content-between p-4 border rounded bg-light">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill text-success fs-2 me-3"></i>
                                    <div>
                                        <h4 class="text-success mb-2">Answer Sheet Already Uploaded</h4>
                                        <p class="mb-1">Your answer sheet has been successfully submitted.</p>
                                        <p class="mb-0 text-muted">
                                            @if($assign_exam_student && $assign_exam_student->all_question_one_file_upload)
                                                <strong>Uploaded File:</strong> {{ basename($assign_exam_student->all_question_one_file_upload) }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-warning mt-4" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                                    <div>
                                        <h6 class="alert-heading mb-1">Need to Re-upload?</h6>
                                        <p class="mb-0">If you need to upload a new answer sheet, please contact the administrator to reset your submission.</p>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- <div class="mt-4 p-3 border rounded bg-light">
                                <h6 class="mb-2">Contact Information:</h6>
                                <ul class="list-unstyled mb-0">
                                    <li><i class="bi bi-envelope me-2"></i> Email: administrator@institution.edu</li>
                                    <li><i class="bi bi-telephone me-2"></i> Phone: +1 (555) 123-4567</li>
                                    <li><i class="bi bi-building me-2"></i> Office: Administration Building, Room 101</li>
                                </ul>
                            </div> --}}
                        </div>
                    </div>
                @else
                    <!-- Upload Section (Only show if not already uploaded) -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Upload Answer Sheet</h5>
                        </div>
                        <div class="card-body">
                            <!-- Upload Form -->
                            <form id="uploadForm" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">
                                
                                <!-- Selected File Name Display -->
                                <div id="selectedFileContainer" class="mb-3" style="display: none;">
                                    <div class="selected-file-card d-flex align-items-center justify-content-between p-3 border rounded bg-light">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-file-earmark-pdf text-danger fs-4 me-3"></i>
                                            <div>
                                                <h6 class="mb-0" id="selectedFileName"></h6>
                                                <small class="text-muted" id="selectedFileSize"></small>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-danger" id="removeSelectedFile">
                                            <i class="bi bi-x"></i> Remove
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Upload Area -->
                                <div class="mb-4">
                                    <div class="upload-area" id="uploadArea">
                                        <div class="mb-2">
                                            <i class="bi bi-cloud-upload fs-1 text-muted"></i>
                                        </div>
                                        <h6 class="mb-2">Choose your answer sheet</h6>
                                        <p class="text-muted mb-2 small">Click to browse or drag and drop your PDF file here</p>
                                        <button type="button" class="btn btn-primary btn-sm" id="uploadBtn">
                                            <i class="bi bi-upload me-1"></i> Choose File
                                        </button>
                                        <input type="file" class="file-input" id="file" name="file" accept=".pdf,application/pdf" required>
                                        <div class="form-text mt-1 small">Allowed format: PDF only (Max: 10MB)</div>
                                    </div>
                                    <div id="fileError" class="text-danger mt-2" style="display: none;"></div>
                                </div>

                                <!-- PDF Preview -->
                                <div id="pdfPreviewContainer" style="display: none;" class="mb-3">
                                    <h6 class="mb-2">Preview:</h6>
                                    <div class="border rounded p-2" style="background-color: #f8f9fa;">
                                        <iframe id="pdfPreview" 
                                                style="width: 100%; height: 600px; border: 1px solid #ddd;" 
                                                frameborder="0">
                                        </iframe>
                                    </div>
                                </div>
                                
                                <div class="alert alert-info" role="alert">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Please ensure your answer sheet is clear and readable before uploading.
                                </div>
                                
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                        <i class="bi bi-upload me-1"></i> Upload Answer Sheet
                                    </button>
                                </div>
                            </form>
                            
                            <!-- Upload Status Message -->
                            <div id="uploadStatus" class="mt-3"></div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

@include('theme.scripts')
<script src="{{ asset(theme . 'assets/vendor/js/bootstrap.js') }}"></script>
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js")}}'></script>

<!-- Add SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Countdown Timer
    function updateCountdown() {
        const expireTime = new Date("{{ Carbon\Carbon::parse($exam_link->token_expire_at)->format('Y-m-d H:i:s') }}").getTime();
        const now = new Date().getTime();
        const distance = expireTime - now;

        if (distance < 0) {
            document.getElementById('countdown').innerHTML = "EXPIRED";
            document.getElementById('countdownBadge').classList.remove('bg-label-warning');
            document.getElementById('countdownBadge').classList.add('bg-label-danger');
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        let countdownText = '';
        if (days > 0) {
            countdownText = days + "d " + hours + "h " + minutes + "m " + seconds + "s";
        } else if (hours > 0) {
            countdownText = hours + "h " + minutes + "m " + seconds + "s";
        } else if (minutes > 0) {
            countdownText = minutes + "m " + seconds + "s";
        } else {
            countdownText = seconds + "s";
            document.getElementById('countdownBadge').classList.remove('bg-label-warning');
            document.getElementById('countdownBadge').classList.add('bg-label-danger');
        }

        document.getElementById('countdown').innerHTML = countdownText;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);

    @if($exam_link->is_submitted_exam != 'y' && (!$assign_exam_student || $assign_exam_student->is_answer_sheet_upload != 'y'))
    // DOM Elements
    const uploadArea = document.getElementById('uploadArea');
    const uploadBtn = document.getElementById('uploadBtn');
    const fileInput = document.getElementById('file');
    const fileError = document.getElementById('fileError');
    const pdfPreviewContainer = document.getElementById('pdfPreviewContainer');
    const pdfPreview = document.getElementById('pdfPreview');
    const submitBtn = document.getElementById('submitBtn');
    const uploadForm = document.getElementById('uploadForm');
    const selectedFileContainer = document.getElementById('selectedFileContainer');
    const selectedFileName = document.getElementById('selectedFileName');
    const selectedFileSize = document.getElementById('selectedFileSize');
    const removeSelectedFileBtn = document.getElementById('removeSelectedFile');

    uploadArea.addEventListener('click', () => {
        fileInput.click();
    });

    uploadBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.click();
    });

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, unhighlight, false);
    });

    function highlight() {
        uploadArea.classList.add('dragover');
    }

    function unhighlight() {
        uploadArea.classList.remove('dragover');
    }

    uploadArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            fileInput.files = files;
            handleFileSelection();
        }
    }

    fileInput.addEventListener('change', handleFileSelection);

    function handleFileSelection() {
        const file = fileInput.files[0];
        
        fileError.style.display = 'none';
        fileError.textContent = '';
        pdfPreviewContainer.style.display = 'none';
        submitBtn.disabled = true;

        if (!file) {
            selectedFileContainer.style.display = 'none';
            return;
        }

        if (file.type !== 'application/pdf') {
            fileError.textContent = 'Please select a PDF file only.';
            fileError.style.display = 'block';
            fileInput.value = '';
            selectedFileContainer.style.display = 'none';
            return;
        }

        const maxSize = 10 * 1024 * 1024;
        if (file.size > maxSize) {
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            fileError.textContent = `File size (${fileSizeMB}MB) exceeds the maximum limit of 10MB.`;
            fileError.style.display = 'block';
            fileInput.value = '';
            selectedFileContainer.style.display = 'none';
            return;
        }

        const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
        selectedFileName.textContent = file.name;
        selectedFileSize.textContent = `${fileSizeMB} MB`;
        selectedFileContainer.style.display = 'block';

        const fileURL = URL.createObjectURL(file);
        pdfPreview.src = fileURL;
        pdfPreviewContainer.style.display = 'block';
        submitBtn.disabled = false;
    }

    removeSelectedFileBtn.addEventListener('click', () => {
        fileInput.value = '';
        selectedFileContainer.style.display = 'none';
        pdfPreviewContainer.style.display = 'none';
        submitBtn.disabled = true;
        fileError.style.display = 'none';
    });

    // Handle form submission
    uploadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const originalBtnText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Uploading...';
        
        fetch('{{ route("exam.upload.submit") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let timerInterval;
                let countdown = 10;
                
                Swal.fire({
                    icon: 'success',
                    title: 'Answer Sheet Uploaded Successfully!',
                    html: '<div style="font-size: 1.1em;">This window will close in <strong id="countdown-timer">10</strong> seconds...</div>',
                    timer: 10000,
                    timerProgressBar: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: true,
                    confirmButtonText: 'Close Now',
                    confirmButtonColor: '#696cff',
                    didOpen: () => {
                        const countdownElement = document.getElementById('countdown-timer');
                        timerInterval = setInterval(() => {
                            countdown--;
                            if (countdownElement && countdown > 0) {
                                countdownElement.textContent = countdown;
                            }
                        }, 1000);
                    },
                    willClose: () => {
                        clearInterval(timerInterval);
                    }
                }).then((result) => {
                    window.close();
                    
                    setTimeout(() => {
                        if (!window.closed) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Upload Successful!',
                                html: 'Your answer sheet has been uploaded successfully.<br><br>Please close this tab manually.',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#696cff',
                                allowOutsideClick: false
                            });
                        }
                    }, 500);
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    text: data.message,
                    confirmButtonText: 'Try Again',
                    confirmButtonColor: '#ea5455'
                });
                
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        })
        .catch(error => {
            console.error('Upload error:', error);
            
            Swal.fire({
                icon: 'error',
                title: 'Upload Failed',
                text: 'An unexpected error occurred. Please try again.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ea5455'
            });
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        });
    });
    @endif
</script>
</body>
</html>

@include('theme.bottom')