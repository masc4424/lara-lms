@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
@endsection
@section('title',  'Certificates')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body') 
<div class="col-xl-12 mb-2">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{ route('curriculum-certificate.certificates.index') }}" 
           class="nav-link {{ Request::segment(3) === 'index' ? 'active' : '' }}" 
           role="tab">
            Certificates
        </a>
      </li>
      <li class="nav-item">
          <a href="{{ route('curriculum-certificate.certificates.template') }}" 
            class="nav-link {{ Request::segment(3) === 'template' ? 'active' : '' }}" 
            role="tab">
              Templates
          </a>
      </li>
    
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li> 
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li> 
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>  
    </ul>
  </div>
</div>
@if($certificate == 0)
<div class="card d-flex align-items-center justify-content-center mb-2">
    <h5 class="text-center mb-2 mt-4">
      No Certificates Generated Yet.
    </h5>
    <div class="text-center mb-1 mt-2">      
        <img class="w-75" src="{{ asset('images/default/certification_template.png') }}" alt="">
    </div>
    <p class="text-center mb-4 mt-1">
      <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="ti ti-plus me-1"></i>Generate Certificates
        </button>
        <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
          <li><a class="dropdown-item" href="{{ route('curriculum-certificate.certificates.program_certificate') }}" data-action="program">Program</a></li>
          <li><a class="dropdown-item" href="{{ route('curriculum-certificate.certificates.course_certificate') }}" data-action="course">Course</a></li>
        </ul>
      </div>   
    </p>
</div>
@else
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-md-between mt-3">
      <h4 class="card-header">Certificates</h4>
      <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="ti ti-plus me-1"></i>Generate Certificates
        </button>
        <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
          <li><a class="dropdown-item" href="{{ route('curriculum-certificate.certificates.program_certificate') }}" data-action="program">Program</a></li>
          <li><a class="dropdown-item" href="{{ route('curriculum-certificate.certificates.course_certificate') }}" data-action="course">Course</a></li>
        </ul>
      </div> 
    </div>
  </div>
</div>
@endif
<div class="row d-flex mt-3">
  @foreach ($programs as $program)
    @php
      $details = $program['details'];
    @endphp
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <span class="badge bg-label-info mb-2">Program</span>
              @if ($details['is_publish'] === 'y')
                <span class="badge bg-label-success mb-2">Published</span>
              @endif 
            </div>
            <div class="dropdown">
              <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item change-status"
                    href="javascript:void(0)"
                    data-id="{{ $details['program_id'] }}"
                    data-inverse-status="{{ $details['is_publish'] === 'y' ? 'n' : 'y' }}"
                    data-action="{{ route('curriculum-certificate.change_status') }}">
                      Publish
                  </a>
                </li>
                <li>
                  <a class="dropdown-item"
                    href="{{ route('curriculum-certificate.certificates.program_certificate.view_students', ['university_program_id' => $details['program_id']]) }}">
                      View
                  </a>
                </li>
              </ul>
            </div>
          </div>

          <h6 class="card-title mb-1">{{ $details['name'] }}</h6>
          <span><i class="ti ti-file-certificate text-primary"></i> {{ $details['number_students'] }}</span> 

          @if($details['is_publish'] === 'y')
            <a href="{{ route('curriculum-certificate.certificates.program_certificate.view_students', ['university_program_id' => $details['program_id']]) }}" 
              class="btn btn-primary btn-sm w-100 mt-1">
              View Students <i class="ti ti-chevron-right"></i>
            </a>
          @else
            <a href="javascript:void(0);" class="btn btn-primary btn-sm w-100 change-status mt-1"
              data-id="{{ $details['program_id'] }}"
              data-action="{{ route('curriculum-certificate.change_status') }}"
              data-inverse-status="y">
              Publish
            </a>
          @endif
        </div>
      </div>
    </div>
  @endforeach

  @foreach ($courses as $course)
    @php
      $details = $course['details'];
    @endphp
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <span class="badge bg-label-info mb-2">Course</span>
              @if ($details['is_publish'] === 'y')
                <span class="badge bg-label-success mb-2">Published</span>
              @endif
            </div>
          </div>

          <h6 class="card-title mb-1">{{ $details['title'] }}</h6>
          <span><i class="ti ti-file-certificate text-primary"></i> {{ $details['number_students'] }}</span> 
          &bull;
          <a href="javascript:void(0);" 
            class="side_modal_open" 
            aria-controls="offcanvasEnd1"
            data-action="{{ route('curriculum-certificate.certificates.scheme-details-info', [
              'result_formate_header_id' => $details['result_formate_id'], 
              'course_id' => $details['course_id']
            ]) }}">
            {{ $details['result_formate'] }}
            <i class="ti ti-chevron-right text-primary"></i>
          </a>

          <div class="d-flex justify-content-between gap-1 mt-2">
            <a href="{{ route('curriculum-certificate.certificates.course_certificate.unpublish_view_students', ['course_id' => $details['course_id']]) }}" 
              class="btn btn-primary">
              View Students
            </a>
            @if($details['is_publish'] === 'y')
              <a class="btn btn-primary" 
                href="{{ route('curriculum-certificate.certificates.course_certificate.publish_view_students', ['course_id' => $details['course_id']]) }}">
                Publish Students
              </a>
            @else
              <button class="btn btn-primary" disabled>Publish Students</button>
            @endif
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
  <script>
    ajaxUrl = "<?=$segment == "template" ? route('curriculum-certificate.certificates.template') : route('curriculum-certificate.certificates.index') ?>"
  </script>
  <script src='{{asset(theme."assets/page/certificate.js?v=".RELEASE_VERSION)}}'></script>
@endsection
