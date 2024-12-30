@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Result</a>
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
        <a href="{{ route('grading-certificate.certificates.index') }}" 
           class="nav-link {{ Request::segment(3) === 'index' ? 'active' : '' }}" 
           role="tab">
            Certificates
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('grading-certificate.certificates.template') }}" 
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
        <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.template.create') }}" data-action="program">Program</a></li>
        <li><a class="dropdown-item" href="javascript:void(0);" data-action="course">Course</a></li>
      </ul>
    </div>
  </p>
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
    ajaxUrl = "<?=$segment == "template" ? route('grading-certificate.certificates.template') : route('grading-certificate.certificates.index') ?>",
  </script>
  <script src='{{asset(theme."assets/page/gradebook_index.js?v=".RELEASE_VERSION)}}'></script>
@endsection