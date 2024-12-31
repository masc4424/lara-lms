@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Result</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.index')}}" class="text-primary">Certificates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Program</a>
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
<div class="d-flex gap-3">
  <a href="{{ route('grading-certificate.certificates.index') }}"><i class="fas fa-arrow-left mt-1 text-muted"></i></a>
  <h5>Generate Course Certificates</h5> 
</div>
<div class="row g-2 mb-2">
  <div class="col">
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
                      <select id="term_id" data-id="term_id" name="term_id" class="form-select filter_multi select2" data-allow-clear="true" data-placeholder="All {{ __('adminstaticword.Term') }}" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-allow-clear="true" data-next-id="course_id">
                        @foreach($terms as $term)
                        <option value="{{$term->term_id}}">{{$term->term_name}}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-6 mb-2">
                      <select id="course_id" name="course_id" class="form-select filter_multi select2 select2-hidden-accessible" data-next-url="{{route('ajax.getSectionListByCourse')}}" data-allow-clear="true" data-next-id="section_id" data-placeholder="{{ __('adminstaticword.Select') }} an active course" data-next-value="{{isset($row) ? $row->section_id : ''}}">
                        <option value="">{{ __('adminstaticword.Select') }} an active course</option>
                        @if(isset($row) && $row->course_id)
                          @if(isset($university_program_course) && $university_program_course->isNotEmpty())
                            @foreach($university_program_course as $uni_prog)
                              <option value="{{$uni_prog->course_id}}" {{ (!empty($row->course_id) && $uni_prog->course_id==$row->course_id) ? 'selected' : ''}}>{{$uni_prog->course_name}}</option>
                            @endforeach
                          @else
                            @foreach($course_list as $crs)
                              <option value="{{$crs->id}}" {{ (!empty($row->course_id) && $crs->id==$row->course_id) ? 'selected' : ''}}>{{$crs->title}}</option>
                            @endforeach
                          @endif
                        @endif
                      </select>
                    </div>
                </div>
                <div class="justify-content-center mt-3 text-center">
                  <button type="reset" class="btn btn-label-primary waves-effect">Reset</button>
                  <button id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Get Students</button>
                </div>
              </div>
            </div>
        </div>
    </div>
    <div class="row mb-3">
      <div class="col-12">    
        <div class="d-flex mt-3 align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
          <div class="d-flex gap-2">
            <div>
              <label for="">Template</label>
              <select id="" name="selectedSection" class="form-select select2">
                <option value="">Title here</option>   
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
    <div class="card">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.certificates.course_certificate')}}" data-page="{{__('adminstaticword.program')}}">
        <table class="datatables-ajax table">
          <thead>
              <tr>
                <th><input type="checkbox" class="form-check-input"></th>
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
      document.addEventListener("DOMContentLoaded", function () {
          const termSelect = document.getElementById("term_id");
          const courseSelect = document.getElementById("course_id");
          const accordionHeaderText = document.getElementById("accordionHeaderText");
          const accordionCollapse = document.getElementById("accordionTwo");

          function updateAccordionHeader() {
              // Update only if the accordion is collapsed
              if (!accordionCollapse.classList.contains("show")) {
                  const termText = termSelect.options[termSelect.selectedIndex]?.text || "Select a Term";
                  const courseText = courseSelect.options[courseSelect.selectedIndex]?.text || "Select a Course";

                  accordionHeaderText.innerHTML = `${termText} &bull; ${courseText} &bull; <a class="btn btn-label-success btn-sm h-100 mt-xxl-n1 waves-effect" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd1">10 points <i class="ti ti-chevron-right"></i></a>`;
              }
          }

          termSelect.addEventListener("change", updateAccordionHeader);
          courseSelect.addEventListener("change", updateAccordionHeader);

          // Event listener for accordion collapse
          accordionCollapse.addEventListener("hidden.bs.collapse", updateAccordionHeader);

          accordionCollapse.addEventListener("shown.bs.collapse", function () {
              accordionHeaderText.innerHTML = "Select the following to get the list of students -";
          });

          const getStudentsButton = document.getElementById("get_students");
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

          });
      });
  </script>

  <script src='{{asset(theme."assets/page/course_certificate.js?v=".RELEASE_VERSION)}}'></script>
@endsection