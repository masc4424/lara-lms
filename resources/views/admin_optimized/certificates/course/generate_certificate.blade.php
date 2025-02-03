@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.index')}}" class="text-primary">Certificates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Course</a>
</li>
@endsection
@section('title',  'Generate')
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
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h4 class="card-header">
        <a href="{{ route('grading-certificate.certificates.index') }}"><i class="fas fa-arrow-left mt-2 text-muted"></i></a>
        Generate Course Certificates
      </h4>
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="col">
    <form>
      <div class="accordion" id="accordionExample">
          <div class="card accordion-item">
              <h6 class="accordion-header" id="headingTwo">
                  <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                      <span id="accordionHeaderText">Select the following to get the list of programs</span>
                  </button>
              </h6>
              <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  <div class="row justify-content-center1">
                      <div class="col-md-6 mb-2">
                        <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="course_id" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}">
                          @foreach($terms as $term)
                          <option value="{{$term->term_id}}" >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-md-6 mb-2">
                        <select id="course_id" name="course_id" class="form-select filter_multi select2 select2-hidden-accessible" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} an active course">
                          <option value="">{{ __('adminstaticword.Select') }} an active course</option>
                        </select>
                      </div>
                  </div>
                  <div class="justify-content-center mt-3 text-center">
                    <a href="" class="btn btn-label-primary waves-effect">Reset</a>
                    <button id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Get Students</button>
                  </div>
                </div>
              </div>
          </div>
      </div>
    </form>

    <div class="list mt-3" style="display: none;">
      <div class="row mb-3">
        <div class="col-12">    
          <div class="d-flex mt-3 align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
            <div class="d-flex gap-2">
              <div>
                <label for="">Template</label>
                <select id="" name="selectedSection" class="form-select select2">
                  <option value="1">Title here</option>   
                </select>
              </div> 
              <button class="btn btn-label-primary h-100" style="margin-top: 21px;"><i class="ti ti-eye"></i></button>
            </div>
            <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="{{route('grading-certificate.certificates.course_certificate.generate_certificate')}}">
              Generate Certificates
            </a>
          </div>
        </div>
      </div>
    <div class="d-flex text-danger">
      <i class="ti ti-info-circle fs-6"> </i>
      <p class="px-1" style="font-size: 12px;">You cannot generate certificates for students whose grades are not available or are marked as F & Ab (Failed & absent).</p>
    </div>
    <div class="card mt-3">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.certificates.course_certificate')}}" data-page="{{__('adminstaticword.student')}}">
        <table class="datatables-ajax table">
          <thead>
              <tr>
                <th></th>
                <th>Name</th>
                <th>Score</th>
                <th>Grade</th>
              </tr>
          </thead>
        </table>
      </div>
    </div>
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
    document.addEventListener('DOMContentLoaded', function() {
      const getStudentsBtn = document.getElementById('get_students');
      const accordionBody = document.getElementById('accordionTwo');
      const accordionHeaderText = document.getElementById('accordionHeaderText');
      const accordion = new bootstrap.Collapse(accordionBody, { toggle: false });

      getStudentsBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        const termSelect = document.getElementById('term_id');
        const termId = termSelect.value;
        const termText = termSelect.options[termSelect.selectedIndex].text;

        const courseSelect = document.getElementById('course_id');
        const courseId = courseSelect.value;
        const courseText = courseSelect.options[courseSelect.selectedIndex].text;

        if (!termId || !courseId) {
          toastr.error('Please fill in all required fields');
          return;
        }

        accordionHeaderText.innerHTML = `${termText} &bull; ${courseText} &bull; <a class="btn btn-label-success btn-sm h-100 mt-xxl-n1 waves-effect text-success side_modal_open" aria-controls="offcanvasEnd" data-action="{{ route('grading-certificate.certificates.scheme-details-info')}}">10 Point<i class="ti ti-chevron-right"></i></a>`;
        accordion.hide();
        
        const formData = new FormData();
        formData.append('term_id', termId);
        formData.append('course_id', courseId);

        const table = $('.datatables-ajax').DataTable();
        
        const baseUrl = $('.card-datatable').data('ajax-url');
        const queryParams = new URLSearchParams(formData).toString();
        const newAjaxUrl = `${baseUrl}?${queryParams}`;
        
        table.ajax.url(newAjaxUrl).load();

        document.querySelector('.row.mb-3')?.style.setProperty('display', 'block');
        document.querySelector('.text-danger')?.style.setProperty('display', 'flex');
        document.querySelector('.list.mt-3')?.style.setProperty('display', 'block');
      });

      document.querySelector('.accordion-button').addEventListener('click', function() {
        if (accordionBody.classList.contains('show')) {
          accordion.hide();
        } else {
          accordion.show();
        }
      });
    });
  </script>

  <script src='{{asset(theme."assets/page/course_certificate.js?v=".RELEASE_VERSION)}}'></script>
@endsection