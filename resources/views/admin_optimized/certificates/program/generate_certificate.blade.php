@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Result</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-primary">Certificates</a>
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
<div class="row">
  <div class="col-12">
      <div class="d-flex gap-3">
        <a href="{{ route('grading-certificate.certificates.index') }}"><i class="fas fa-arrow-left mt-1 text-muted"></i></a>
        <h5>Generate Certificates</h5>
      </div>
  </div>
</div> 
{{-- @if ($scheme == 0) --}}

{{-- @else --}}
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
                            <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term">
                                @foreach($terms as $term)
                                <option value="{{$term->term_id}}" @if($term->term_id == $lest_term_id) selected @endif>{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            
                        </div>
                        <div class="col-md-6 mb-2">
                          <select id="centre_id" name="centre_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Centre">
                            <option value="">Select Centre</option>
                            @foreach($centres as $centre)
                            <option value="{{$centre->academic_struct_id}}">{{$centre->struct_name}}</option>
                            @endforeach                              
                          </select>
                        </div>
                        <div class="col-md-6 mb-2">
                          <select id="account" name="account" class="form-select select2" data-allow-clear="true" data-placeholder="Select Department" style="width:100%">
                            <option value="">Select Department</option>
                            @foreach($departments as $department)
                            <option value="{{$department->academic_struct_id}}">{{$department->struct_name}}</option>
                            @endforeach
                          </select>
                        </div>
                        <div class="col-md-6 mb-2">
                          <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Program">
                            <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>
                            @foreach($university_programs as $program)
                            <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                            @endforeach
                          </select>
                        </div>
                        <div class="col-md-6 mb-2 form-group select2-primary">
                          <select id="program_id" name="program_id[]" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Choose Semesters" multiple>
                            @foreach($programs as $value)
                              <option value="{{$value->program_id}}">{{$value->name}}</option>
                            @endforeach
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
    
    <div class="row mb-3">
      <div class="col-12">    
        <div class="d-flex mt-3 align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
          <div class="d-flex gap-2">
            <div>
              <label for="">Signatory</label>
              <select id="" name="selectedSection" class="form-select select2">
                <option value="">Title here</option>   
              </select>
            </div>
            <button class="btn btn-label-primary h-100" style="margin-top: 21px;"><i class="ti ti-eye"></i></button>
          </div>
          <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="{{route('grading-certificate.certificates.program_certificate.generate_program_certificate')}}">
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
      <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.certificates.program_certificate')}}" data-page="{{__('adminstaticword.student')}}">
        <table class="datatables-ajax table">
          <thead>
              <tr>
                <th><input type="checkbox" class="form-check-input"></th>
                <th>Student Name</th>
                <th>Credits Earned</th>
                <th>CGPA</th>
                <th>Score</th>
                <th>Action</th>
              </tr>
          </thead>
        </table>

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
      </div>
    </div>
  </div>
</div>
{{-- @endif --}}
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
          const programSelect = document.getElementById("university_program_id");
          const accordionHeaderText = document.getElementById("accordionHeaderText");
          const accordionCollapse = document.getElementById("accordionTwo");

          function updateAccordionHeader() {
              if (!accordionCollapse.classList.contains("show")) {
                  const termText = termSelect.options[termSelect.selectedIndex]?.text || "Select a Term";
                  const programText = programSelect.options[programSelect.selectedIndex]?.text || "Select a Program";

                  accordionHeaderText.innerHTML = `${termText} &bull; ${programText} &bull; <a class="btn btn-label-success btn-sm h-100 mt-xxl-n1 waves-effect" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd1">10 points <i class="ti ti-chevron-right"></i></a>`;
              }
          }

          termSelect.addEventListener("change", updateAccordionHeader);
          programSelect.addEventListener("change", updateAccordionHeader);

          accordionCollapse.addEventListener("hidden.bs.collapse", updateAccordionHeader);

          accordionCollapse.addEventListener("shown.bs.collapse", function () {
              accordionHeaderText.innerHTML = "Select the following to get the list of programs";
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

  <script src='{{asset(theme."assets/page/certificate_index.js?v=".RELEASE_VERSION)}}'></script>
@endsection