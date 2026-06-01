@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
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
<!-- <div class="col-xl-12 mb-2">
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
</div> -->

@if ($templates->isNotEmpty())
  <div class="row">
    <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
        <div class="col-md-4">
        <h4 class="card-header">Template</h4>
        </div>
        <div class="dropdown">
          <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="ti ti-plus me-1"></i>Create
          </button>
          <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
            <li><a class="dropdown-item" href="{{ route('curriculum-certificate.certificates.template.program_create') }}" data-action="program">Program</a></li>
            <li><a class="dropdown-item" href="{{ route('curriculum-certificate.certificates.template.course_create') }}" data-action="course">Course</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    @foreach($templates as $template)
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                @if(isset($template->type))
                  <span class="badge bg-label-info mb-2">
                    {{ $template->type === 'p' ? 'Program' : ($template->type === 'c' ? 'Course' : $template->type) }}
                  </span>
                @endif
                @if(isset($template->is_active))
                  <span class="badge bg-label-{{ $template->is_active === 'y' ? 'success' : 'danger' }} mb-2">
                      {{ $template->is_active === 'y' ? 'Active' : 'Inactive' }}
                  </span>
                @endif

              </div>
              <div class="dropdown">
                <a href="javascript:void(0);" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="ti ti-dots-vertical"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <!-- <li><a class="dropdown-item" href="#">Edit</a></li> -->
                  <li>
                    <a class="change-status cursor-pointer dropdown-item" data-id="{{ $template->certificate_header_id }}" data-action="{{ route('curriculum-certificate.template_change_status') }}" data-inverse-status="{{ $template->is_active == 'n' ? 'y' : 'n' }}">{{ $template->is_active === 'y' ? 'Deactivate' : 'Activate' }}</a>
                  </li>
                  <li>
                    <form class="form-delete" method="post" data-id="{{ $template->certificate_header_id }}" data-title="{{ $template->name }}" action="{{route('curriculum-certificate.template_delete', ['id' => $template->certificate_header_id])}}">
                      @csrf
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                    </form>
                  </li>

                </ul>
              </div>
            </div>
            <h6 class="card-title">{{ $template->name }}</h6>
            <div class="mt-2">
              <a href="{{ route('curriculum-certificate.certificates.preview', ['template_id' => $template->certificate_header_id]) }}" class="btn btn-primary btn-sm w-100 mb-xxl-n1">Preview <i class="ti ti-chevron-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div> 
@else
  <div class="card d-flex align-items-center justify-content-center mb-2"> 
    <h5 class="text-center mb-2 mt-4">Certificate Template Missing!</h5>
    <div class="text-center mb-1 mt-2">      
      <img class="w-75" src="{{ asset('images/default/no_slot.png') }}" alt="">
    </div>
    <p class="text-center mb-4 mt-1">
      <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="ti ti-plus me-1"></i>Create Template
        </button>
        <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
          <li><a class="dropdown-item" href="{{ route('curriculum-certificate.certificates.template.program_create') }}" data-action="program">Program</a></li>
          <li><a class="dropdown-item" href="{{ route('curriculum-certificate.certificates.template.course_create') }}" data-action="course">Course</a></li>
        </ul>
      </div>
    </p>
  </div>
@endif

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
  <script src='{{asset(theme."assets/page/certificate_template.js?v=".RELEASE_VERSION)}}'></script>
@endsection