@extends(view_student.'/layouts.master')
@section('title', 'Authentication')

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

<!-- Device Check Modal -->
<div class="modal fade" id="deviceCheckModal" tabindex="-1" aria-labelledby="deviceCheckModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deviceCheckModalLabel">Checking Devices</h5>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-4">This might take sometime</p>
                
                <!-- Speaker Check -->
                <div class="card mb-3">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="me-3" id="speaker-status">
                                <i class="fas fa-spinner fa-spin text-warning fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold mb-2">Speaker</div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-volume-up me-2"></i>
                                    <select class="form-select form-select-sm" id="speaker-select" disabled>
                                        <option>Detecting...</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Microphone Check -->
                <div class="card mb-3">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="me-3" id="microphone-status">
                                <i class="fas fa-spinner fa-spin text-warning fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold mb-2">Microphone</div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-microphone me-2"></i>
                                    <select class="form-select form-select-sm" id="microphone-select" disabled>
                                        <option>Detecting...</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Camera Check -->
                <div class="card mb-4">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="me-3" id="camera-status">
                                <i class="fas fa-spinner fa-spin text-warning fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold mb-2">Camera</div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-camera me-2"></i>
                                    <select class="form-select form-select-sm" id="camera-select" disabled>
                                        <option>Detecting...</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center">
                    <button type="button" class="btn btn-success me-2" id="ok-btn" style="display: none;">
                        <i class="fas fa-check me-1"></i> OK
                    </button>
                    <button type="button" class="btn btn-primary" id="retry-btn" style="display: none;">
                        <i class="fas fa-redo me-1"></i> Re-try
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================= -->

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Authentication</h5>
    </div>
  </div>
</div>

<!-- ====================== -->
<div class="container-fluid">
  <div class="row">
    <div class="col-md-7">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">
            <i class="fas fa-user-check me-2"></i>Identity Verification
          </h5>
          <span class="badge bg-warning" id="auth-status-badge">Pending</span>
        </div>
        <div class="card-body text-center">
          <div class="py-5">
            <i class="fas fa-camera fa-3x text-muted mb-3"></i>
            <h6 class="text-muted">Waiting for device check completion...</h6>
            <p class="text-muted small">
              Please complete the device compatibility check to proceed with identity verification.
            </p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-md-5">
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">Exam Details</h5>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-4">
              <strong>Student Name:</strong>
            </div>
            <div class="col-8">
              {{ Auth::user()->full_name ?? 'N/A' }}
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-4">
              <strong>Exam Name:</strong>
            </div>
            <div class="col-8">
              {{ $exam_data->name ?? $exam_name ?? 'N/A' }}
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-4">
              <strong>Subject:</strong>
            </div>
            <div class="col-8">
              <span class="text-muted">N/A</span>
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-4">
              <strong>Start Time:</strong>
            </div>
            <div class="col-8">
              @if(isset($exam_data->start_time) && $exam_data->start_time)
                {{ \Carbon\Carbon::parse($exam_data->start_time)->format('d M Y, h:i A') }}
              @else
                <span class="text-warning">Not Started</span>
              @endif
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-4">
              <strong>Duration:</strong>
            </div>
            <div class="col-8">
              @if(isset($exam_data->duration_in_minutes) && $exam_data->duration_in_minutes)
                {{ $exam_data->duration_in_minutes }} minutes
                <small class="text-muted">({{ floor($exam_data->duration_in_minutes / 60) }}h {{ $exam_data->duration_in_minutes % 60 }}m)</small>
              @else
                <span class="text-muted">N/A</span>
              @endif
            </div>
          </div>

          <!-- Exam Status -->
          <div class="row">
            <div class="col-12">
              @if(isset($exam_data->start_time) && $exam_data->start_time)
                <div class="alert alert-info mb-0">
                  <i class="fas fa-info-circle me-2"></i>
                  <strong>Status:</strong> Exam in progress
                </div>
              @else
                <div class="alert alert-warning mb-0">
                  <i class="fas fa-clock me-2"></i>
                  <strong>Status:</strong> Ready to start
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
  var image_verify = "{{route('verify.webcam.image')}}"
  var start_exam_url = "{{route('myexams.preprocessing', ['slug' => str_slug($exam_name), 'id' => $examination_id])}}";
  console.log('start_exam_url:', start_exam_url)
</script>
<script src='{{asset(theme."assets/page/student/examination_auth.js?v=".time())}}'></script>
@endsection