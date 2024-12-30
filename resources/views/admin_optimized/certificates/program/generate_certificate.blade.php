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
        <i class="fas fa-arrow-left mt-1"></i>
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
          <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="">
            Generate Certificates
          </a>
        </div>
      </div>
    </div>
    <div class="d-flex text-danger">
      <i class="ti ti-info-circle fs-6"> </i>
      <p class="px-1" style="font-size: 12px;">You cannot generate certificates for students whose grades are not available or are marked as F & Ab (Failed & absent).</p>
    </div>

    <div id="dataTableCard" class="card mt-3">
      <div class="card-datatable table-responsive">
        <table class="datatables-ajax table">
          <thead>
              <tr>
                <th><input type="checkbox" class="form-check-input select-all"></th>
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
              <h5 id="offcanvasEndLabel" class="offcanvas-title"><i class="ti ti-ti ti-settings"></i>Lab Practicals</h5>
              <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>
          <p class="m-4 mb-0 mt-xxl-n4 text-muted">Media & Communications 2024-2025</p>
          <div class="offcanvas-body mx-0 flex-grow-0"> 
              <p class="text-muted">RUBRIC DESCRIPTION</p>                         
              <div class="accordion" id="accordionExample1">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo1">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo1"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Excellent &bull; 5 Points
                    </button>
                  </h2>
                  <div
                    id="accordionTwo1"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo1"
                    data-bs-parent="#accordionExample1">
                    <div class="accordion-body">
                      <div class="row justify-content-center1">
                          <p class="text-muted">DESCRIPTION</p>
                          <p>
                              Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                              Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                          </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
    
              <div class="accordion mt-2" id="accordionExample2">
                  <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingTwo2">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionTwo2"
                          aria-expanded="true"
                          aria-controls="accordionTwo">
                          Good &bull; 4 Points
                        </button>
                      </h2>
                      <div
                        id="accordionTwo2"
                        class="accordion-collapse collapse"
                        aria-labelledby="headingTwo2"
                        data-bs-parent="#accordionExample2">
                        <div class="accordion-body">
                          <div class="row justify-content-center1">
                              <p class="text-muted">DESCRIPTION</p>
                              <p>
                                  Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                  Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                              </p>
                          </div>
                        </div>
                      </div>
                    </div>
              </div>

              <div class="accordion mt-2" id="accordionExample3">
                  <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingTwo3">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionTwo3"
                          aria-expanded="true"
                          aria-controls="accordionTwo">
                          Average &bull; 3 Points
                        </button>
                      </h2>
                      <div
                        id="accordionTwo3"
                        class="accordion-collapse collapse"
                        aria-labelledby="headingTwo3"
                        data-bs-parent="#accordionExample3">
                        <div class="accordion-body">
                          <div class="row justify-content-center1">
                              <p class="text-muted">DESCRIPTION</p>
                              <p>
                                  Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                  Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                              </p>
                          </div>
                        </div>
                      </div>
                    </div>
              </div>

              <div class="accordion mt-2" id="accordionExample4">
                  <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingTwo4">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionTwo4"
                          aria-expanded="true"
                          aria-controls="accordionTwo">
                          Below Average &bull; 2 Points
                        </button>
                      </h2>
                      <div
                        id="accordionTwo4"
                        class="accordion-collapse collapse"
                        aria-labelledby="headingTwo1"
                        data-bs-parent="#accordionExample4">
                        <div class="accordion-body">
                          <div class="row justify-content-center1">
                              <p class="text-muted">DESCRIPTION</p>
                              <p>
                                  Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                  Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                              </p>
                          </div>
                        </div>
                      </div>
                    </div>
              </div>

              <div class="accordion mt-2" id="accordionExample5">
                  <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingTwo5">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionTwo1"
                          aria-expanded="true"
                          aria-controls="accordionTwo">
                          Poor &bull; 1 Point
                        </button>
                      </h2>
                      <div
                        id="accordionTwo5"
                        class="accordion-collapse collapse"
                        aria-labelledby="headingTwo5"
                        data-bs-parent="#accordionExample5">
                        <div class="accordion-body">
                          <div class="row justify-content-center1">
                              <p class="text-muted">DESCRIPTION</p>
                              <p>
                                  Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                  Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                              </p>
                          </div>
                        </div>
                      </div>
                    </div>
              </div>

              <div class="accordion mt-2" id="accordionExample6">
                  <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingTwo6">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionTwo6"
                          aria-expanded="true"
                          aria-controls="accordionTwo">
                          Fail &bull; 0 Points
                        </button>
                      </h2>
                      <div
                        id="accordionTwo1"
                        class="accordion-collapse collapse"
                        aria-labelledby="headingTwo6"
                        data-bs-parent="#accordionExample6">
                        <div class="accordion-body">
                          <div class="row justify-content-center1">
                              <p class="text-muted">DESCRIPTION</p>
                              <p>
                                  Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                  Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                              </p>
                          </div>
                        </div>
                      </div>
                    </div>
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