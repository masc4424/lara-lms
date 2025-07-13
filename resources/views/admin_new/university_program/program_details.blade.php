@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Term</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Sell Program</a>
</li>
@endsection
@section('title','Program Details')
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
  <div class="container mt-4">
      <form id="programDetailsForm" method="POST" data-action="{{ route('sell_program.save_details', $record->term_sell_program_id) }}" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="term_sell_program_id" value="{{ $record->term_sell_program_id }}">
          
          <!-- First Row: Product Details and Class Information -->
          <div class="row mb-4">
              <div class="col-lg-6">
                  <!-- Product Details Card -->
                  <div class="card h-100">
                      <div class="card-header">
                          <h5 class="card-title mb-0">Product Details</h5>
                      </div>
                      <div class="card-body">
                          <div class="row">
                              <div class="col-md-6 mb-3">
                                  <label for="displayName" class="form-label">Display Name</label>
                                  <input type="text" name="display_name" class="form-control" id="displayName" placeholder="Enter display name" value="{{ old('display_name', $existingDetails->display_name ?? '') }}">
                              </div>
                              <div class="col-md-6 mb-3">
                                  <label for="language" class="form-label">Language</label>
                                  <select name="languages" class="form-select" id="language">
                                      <option value="">Select Language</option>
                                      <option value="english" {{ (old('languages', $existingDetails->languages ?? '') == 'english') ? 'selected' : '' }}>English</option>
                                      <option value="hindi" {{ (old('languages', $existingDetails->languages ?? '') == 'hindi') ? 'selected' : '' }}>Hindi</option>
                                      <option value="spanish" {{ (old('languages', $existingDetails->languages ?? '') == 'spanish') ? 'selected' : '' }}>Spanish</option>
                                      <option value="french" {{ (old('languages', $existingDetails->languages ?? '') == 'french') ? 'selected' : '' }}>French</option>
                                  </select>
                              </div>
                          </div>
                          <div class="mb-3">
                              <label for="description" class="form-label">Description</label>
                              <textarea name="description" class="form-control" id="description" rows="4" placeholder="Enter product description">{{ old('description', $existingDetails->description ?? '') }}</textarea>
                          </div>
                          <div class="mb-3">
                              <label for="productImage" class="form-label">Product Image</label>
                              <div id="imageUploadContainer" class="border border-2 border-dashed rounded p-5 text-center bg-light" style="min-height: 200px;">
                                  @if(isset($existingDetails) && $existingDetails->image)
                                      <!-- Show existing image -->
                                      <div id="imagePreviewArea">
                                          <img id="previewImg" src="{{ asset('lms_media/program_files/program_img/' . $existingDetails->image) }}" alt="Product Image" class="img-fluid rounded" style="max-height: 180px; object-fit: cover;">
                                          <div class="mt-2">
                                              <small class="text-muted d-block" id="fileName">{{ basename($existingDetails->image) }}</small>
                                              <small class="text-muted d-block">Current Image</small>
                                              <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeImage()">
                                                  Remove
                                              </button>
                                          </div>
                                      </div>
                                      <!-- Default upload area (hidden when image exists) -->
                                      <div id="uploadArea" class="d-none">
                                          <div class="mb-3">
                                              <i class="fas fa-upload text-muted" style="font-size: 2rem;"></i>
                                          </div>
                                          <h6 class="mb-2 text-muted">Drag and drop your image here</h6>
                                          <p class="text-muted mb-3">or</p>
                                          <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('productImage').click()">
                                              Browse Image
                                          </button>
                                      </div>
                                  @else
                                      <!-- Default upload area -->
                                      <div id="uploadArea" class="d-flex flex-column align-items-center justify-content-center h-100">
                                          <div class="mb-3">
                                              <i class="fas fa-upload text-muted" style="font-size: 2rem;"></i>
                                          </div>
                                          <h6 class="mb-2 text-muted">Drag and drop your image here</h6>
                                          <p class="text-muted mb-3">or</p>
                                          <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('productImage').click()">
                                              Browse Image
                                          </button>
                                      </div>
                                      
                                      <!-- Image preview area (hidden by default) -->
                                      <div id="imagePreviewArea" class="d-none">
                                          <img id="previewImg" src="" alt="Product Image" class="img-fluid rounded" style="max-height: 180px; object-fit: cover;">
                                          <div class="mt-2">
                                              <small class="text-muted d-block" id="fileName"></small>
                                              <small class="text-muted d-block" id="fileSize"></small>
                                              <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeImage()">
                                                  Remove
                                              </button>
                                          </div>
                                      </div>
                                  @endif
                                  
                                  <input type="file" name="image" class="d-none" id="productImage" accept="image/*" onchange="handleImageUpload(this)">
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              
              <div class="col-lg-6">
                  <!-- Class Information Card -->
                  <div class="card h-100">
                      <div class="card-header">
                          <h5 class="card-title mb-0">Class Information</h5>
                      </div>
                      <div class="card-body">
                          <div class="row">
                              <div class="col-md-6 mb-3">
                                  <label for="noOfTeacher" class="form-label">No. of Teacher</label>
                                  <input type="number" name="teacher_number" class="form-control" id="noOfTeacher" min="0" placeholder="0" value="{{ old('teacher_number', $existingDetails->teacher_number ?? '') }}">
                              </div>
                              <div class="col-md-6 mb-3">
                                  <label for="noOfLessonPlan" class="form-label">No. of Lesson Plan</label>
                                  <input type="number" name="lession_plan" class="form-control" id="noOfLessonPlan" min="0" placeholder="0" value="{{ old('lession_plan', $existingDetails->lession_plan ?? '') }}">
                              </div>
                              <div class="col-md-6 mb-3">
                                  <label for="noOfTotalVideo" class="form-label">No. of Total Video</label>
                                  <input type="number" name="total_video" class="form-control" id="noOfTotalVideo" min="0" placeholder="0" value="{{ old('total_video', $existingDetails->total_video ?? '') }}">
                              </div>
                              <div class="col-md-6 mb-3">
                                  <label for="noOfContent" class="form-label">No. of Content</label>
                                  <input type="number" name="content" class="form-control" id="noOfContent" min="0" placeholder="0" value="{{ old('content', $existingDetails->content ?? '') }}">
                              </div>
                              <div class="col-md-6 mb-3">
                                  <label for="noOfMainExam" class="form-label">No. of Main Exam</label>
                                  <input type="number" name="main_exam" class="form-control" id="noOfMainExam" min="0" placeholder="0" value="{{ old('main_exam', $existingDetails->main_exam ?? '') }}">
                              </div>
                              <div class="col-md-6 mb-3">
                                  <label for="noOfQuiz" class="form-label">No. of Quiz</label>
                                  <input type="number" name="number_quizze" class="form-control" id="noOfQuiz" min="0" placeholder="0" value="{{ old('number_quizze', $existingDetails->number_quizze ?? '') }}">
                              </div>
                              <div class="col-md-6 mb-3">
                                  <label for="noOfAssessment" class="form-label">No. of Assessment</label>
                                  <input type="number" name="number_assement" class="form-control" id="noOfAssessment" min="0" placeholder="0" value="{{ old('number_assement', $existingDetails->number_assement ?? '') }}">
                              </div>
                              <div class="col-md-6 mb-3">
                                  <label for="duration" class="form-label">Duration</label>
                                  <input type="text" name="duration" class="form-control" id="duration" placeholder="e.g., 6 months" value="{{ old('duration', $existingDetails->duration ?? '') }}">
                              </div>
                              <div class="col-md-6 mb-3">
                                  <label for="noOfLiveClasses" class="form-label">No. of Live Classes</label>
                                  <input type="number" name="number_livd_class" class="form-control" id="noOfLiveClasses" min="0" placeholder="0" value="{{ old('number_livd_class', $existingDetails->number_livd_class ?? '') }}">
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Second Row: Syllabus and Payment Details -->
          <div class="row mb-4">
              <div class="col-lg-8">
                  <!-- Syllabus Card -->
                  <div class="card h-100">
                      <div class="card-header">
                          <h5 class="card-title mb-0">Syllabus</h5>
                      </div>
                      <div class="card-body">
                          <div class="mb-3">
                              <label for="syllabusDetails" class="form-label">Syllabus Details</label>
                              <textarea name="syllabus_details" class="form-control" id="syllabusDetails" rows="6" placeholder="Enter syllabus details (Rich text editor will be integrated here)">{{ old('syllabus_details', $existingDetails->syllabus_details ?? '') }}</textarea>
                              <div class="form-text">Rich text editor will be integrated here for formatting options.</div>
                          </div>
                          <div class="mb-3">
                              <label for="syllabusDocument" class="form-label">Syllabus Document (PDF only)</label>
                              <input type="file" name="syllabus_documnet" class="form-control" id="syllabusDocument" accept=".pdf">
                              @if(isset($existingDetails) && $existingDetails->syllabus_documnet)
                                  <div class="mt-2">
                                      <small class="text-muted">Current document: </small>
                                      <a href="{{ asset('lms_media/program_files/syllabus_doc/' . $existingDetails->syllabus_documnet) }}" target="_blank" class="text-primary">
                                          {{ basename($existingDetails->syllabus_documnet) }}
                                      </a>
                                  </div>
                              @endif
                              <div class="form-text">Only PDF files are allowed.</div>
                          </div>
                      </div>
                  </div>
              </div>

              <div class="col-lg-4">
                  <!-- Payment Details Card -->
                  <div class="card h-100">
                      <div class="card-header">
                          <h5 class="card-title mb-0">Payment Details (₹)</h5>
                      </div>
                      <div class="card-body">
                          <div class="mb-3">
                              <label for="actualAmount" class="form-label">Actual Amount</label>
                              <div class="input-group">
                                  <span class="input-group-text">₹</span>
                                  <input type="number" name="actual_amount" class="form-control" id="actualAmount" min="0" step="0.01" placeholder="0.00" value="{{ old('actual_amount', $existingDetails->actual_amount ?? '') }}">
                              </div>
                          </div>
                          <div class="mb-3">
                              <label for="discountPercentage" class="form-label">Discount Percentage</label>
                              <div class="input-group">
                                  <input type="number" name="discount_percentage" class="form-control" id="discountPercentage" min="0" max="100" step="0.01" placeholder="0" value="{{ old('discount_percentage', $existingDetails->discount_percentage ?? '') }}">
                                  <span class="input-group-text">%</span>
                              </div>
                          </div>
                          <div class="mb-3">
                              <label for="discountAmount" class="form-label">Discount Amount</label>
                              <div class="input-group">
                                  <span class="input-group-text">₹</span>
                                  <input type="number" name="discount_amount" class="form-control" id="discountAmount" min="0" step="0.01" placeholder="0.00" value="{{ old('discount_amount', $existingDetails->discount_amount ?? '') }}">
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Action Buttons Row -->
          <div class="row">
              <div class="col-12">
                  <div class="card">
                      <div class="card-body">
                          <div class="d-flex justify-content-end gap-3">
                              <button type="submit" class="btn btn-primary px-4" id="saveButton">
                                  <i class="fas fa-save me-2"></i>
                                  @if(isset($existingDetails) && $existingDetails)
                                      Update Product
                                  @else
                                      Save Product
                                  @endif
                              </button>
                              <button type="button" class="btn btn-secondary px-4" id="cancelButton">
                                  <i class="fas fa-times me-2"></i>Cancel
                              </button>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </form>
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
  <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/university_program_details.js?v=".time())}}'></script>
@endsection