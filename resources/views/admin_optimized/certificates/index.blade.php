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
          <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.program_certificate') }}" data-action="program">Program</a></li>
          <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.course_certificate') }}" data-action="course">Course</a></li>
        </ul>
      </div>   
    </p>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <div class="col-md-4">
       <h5 class="card-header">Certificates</h5>
      </div>
      <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="ti ti-plus me-1"></i>Generate Certificates
        </button>
        <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
          <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.program_certificate') }}" data-action="program">Program</a></li>
          <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.course_certificate') }}" data-action="course">Course</a></li>
        </ul>
      </div> 
    </div>
  </div>
</div>

<div class="row align-items-center mt-3">
  <div class="col-xl-4">
    <select id="term_id" data-id="term_id" name="term_id" 
            class="form-select filter_multi select2" 
            data-allow-clear="true" 
            data-placeholder="All {{ __('adminstaticword.Term') }}" 
            data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" 
            data-next-id="course_id">
      @foreach($terms as $term)
      <option value="{{$term->term_id}}">{{$term->term_name}}</option>
      @endforeach
    </select>
  </div>
  <div class="col-xl-4 offset-xl-4 text-end">
    <div class="input-group gap-3">
      <span class="mt-2">Search:</span>
      <input type="text" class="form-control" placeholder="Search certificates here" aria-label="Search certificates">
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-3">
  <div class="col-md-4 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="badge btn btn-label-info mb-2">Program</span>
            <span class="badge btn btn-label-danger mb-2">Unpublished</span>
          </div>
          <div class="dropdown">
            <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#">Publish</a></li>
              <li><a class="dropdown-item" href="{{route('grading-certificate.certificates.program_certificate.view_students')}}">View</a></li>       
            </ul>
          </div>
        </div>
        <h6 class="card-title">B.Tech in Civil Engineering</h6>
        <a href="#" class="text-muted"><i class="ti ti-file-certificate text-primary"></i> 593</a> &bull;
        <a href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd1">10 Point</a><i class="ti ti-chevron-right me-1 text-primary"></i>
        <div class="mt-2">
          <a href="" class="btn btn-primary btn-sm w-100">Publish</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="badge btn btn-label-info mb-2">Course</span>
            <span class="badge btn btn-label-success mb-2">Published</span>
          </div>
          <div class="dropdown">
            <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#">Unpublish</a></li>
              <li><a class="dropdown-item" href="{{route('grading-certificate.certificates.program_certificate.view_students')}}">View</a></li>
              
            </ul>
          </div>
        </div>
        <h6 class="card-title">B.Tech in Civil Engineering</h6>
        <a href="#" class="text-muted"><i class="ti ti-file-certificate text-primary"></i> 115</a> &bull;
        <a href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd1">10 Point</a><i class="ti ti-chevron-right me-1 text-primary"></i>
        <div class="mt-2">
          <a href="{{ route('grading-certificate.certificates.course_certificate.view_students') }}" class="btn btn-primary btn-sm w-100 mb-xxl-n1">View Students <i class="ti ti-chevron-right"></i></a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="badge btn btn-label-info mb-2">Program</span>
            <span class="badge btn btn-label-success mb-2">Published</span>
          </div>
          <div class="dropdown">
            <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#">Unpublish</a></li>
              <li><a class="dropdown-item" href="{{route('grading-certificate.certificates.program_certificate.view_students')}}">View</a></li>
              
            </ul>
          </div>
        </div>
        <h6 class="card-title">B.Tech in Civil Engineering</h6>
        <a href="#" class="text-muted"><i class="ti ti-file-certificate text-primary"></i> 115</a> &bull;
        <a href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd1">10 Point</a><i class="ti ti-chevron-right me-1 text-primary"></i>
        <div class="mt-2">
          <a href="{{ route('grading-certificate.certificates.program_certificate.view_published_students') }}" class="btn btn-primary btn-sm w-100 mb-xxl-n1">View Students <i class="ti ti-chevron-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd1" aria-labelledby="offcanvasEndLabel1" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
      <h5 id="offcanvasEndLabel" class="offcanvas-title">10 Point Grading Sceme</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <p class="m-4 mb-0 mt-xxl-n4 text-muted">B.Tech in Civil Engineering 2024-2025</p>
  <div class="offcanvas-body mx-0 flex-grow-0"> 
    <div class="card-datatable table-responsive">
      <table class="datatables-basic border table display nowrap">
        <thead>
            <tr>
                <th>GRADE</th>
                <th>SCALE</th>
                <th>POINT</th>
                <th>DESCRIPTION</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>O</td>
                <td>95-100</td>
                <td>10</td>
                <td>Outstanding</td>
            </tr>
            <tr>
                <td>A+</td>
                <td>90-94</td>
                <td>9</td>
                <td>Excellent</td>
            </tr>
            <tr>
                <td>A</td>
                <td>85-89</td>
                <td>8</td>
                <td>Very Good</td>
            </tr>
            <tr>
                <td>B+</td>
                <td>80-84</td>
                <td>7</td>
                <td>Good</td>
            </tr>
            <tr>
                <td>B</td>
                <td>70-79</td>
                <td>6</td>
                <td>Above Average</td>
            </tr>
            <tr>
                <td>C+</td>
                <td>60-69</td>
                <td>5</td>
                <td>Average</td>
            </tr>
            <tr>
                <td>C</td>
                <td>50-59</td>
                <td>4</td>
                <td>Pass</td>
            </tr>
            <tr>
                <td>D</td>
                <td>40-49</td>
                <td>3</td>
                <td>Below Average</td>
            </tr>
            <tr>
                <td>E</td>
                <td>30-39</td>
                <td>2</td>
                <td>Pass</td>
            </tr>
            <tr>
                <td>F</td>
                <td>0-29</td>
                <td>0</td>
                <td>Fail</td>
            </tr>
            <tr>
              <td>Ab</td>
              <td>Ab</td>
              <td>Absent</td>
              <td>Absent</td>
            </tr>
        </tbody>
      </table>
    
    </div>              
  </div>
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

  <script>
      document.addEventListener("DOMContentLoaded", function () {
          const termSelect = document.getElementById("term_id");
          const programSelect = document.getElementById("university_program_id");
          const courseSelect = document.getElementById("course");
          const accordionHeaderText = document.getElementById("accordionHeaderText");
          const accordionCollapse = document.getElementById("accordionTwo");

          function updateAccordionHeader() {
              // Update only if the accordion is collapsed
              if (!accordionCollapse.classList.contains("show")) {
                  const termText = termSelect.options[termSelect.selectedIndex]?.text || "Select a Term";
                  const programText = programSelect.options[programSelect.selectedIndex]?.text || "Select a Program";
                  const courseText = courseSelect.options[courseSelect.selectedIndex]?.text || "Select a Course";

                  accordionHeaderText.innerHTML = `${termText} &bull; ${programText} &bull; ${courseText}`;
              }
          }

          termSelect.addEventListener("change", updateAccordionHeader);
          programSelect.addEventListener("change", updateAccordionHeader);
          courseSelect.addEventListener("change", updateAccordionHeader);

          // Event listener for accordion collapse
          accordionCollapse.addEventListener("hidden.bs.collapse", updateAccordionHeader);

          accordionCollapse.addEventListener("shown.bs.collapse", function () {
              accordionHeaderText.innerHTML = "Select the following to get the list of students -";
          });

          const getStudentsButton = document.getElementById("get_students");
          const sectionDropdown = document.getElementById("sectionDropdown");
          const dataTableCard = document.getElementById("dataTableCard");
          const sectionSelect = document.getElementById("section");
          const selectedSectionDropdown = document.getElementById("selectedSection");

          getStudentsButton.addEventListener("click", function (e) {
              e.preventDefault();

              const bootstrapCollapse = new bootstrap.Collapse(accordionCollapse, {
                  toggle: false
              });
              bootstrapCollapse.hide();

              updateAccordionHeader();

              sectionDropdown.classList.remove("d-none");

              selectedSectionDropdown.value = sectionSelect.value;

              dataTableCard.classList.remove("d-none");
          });
      });
  </script>

  <script>
    var columns = [0,1];
    var title = '';
  </script>

  <script src='{{asset(theme."assets/page/certificate.js?v=".RELEASE_VERSION)}}'></script>
@endsection
