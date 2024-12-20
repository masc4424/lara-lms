@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Result</a>
</li>
@endsection
@section('title',  __('adminstaticword.gradebook'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body')
<div class="row">
  <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h4 class="card-header">{{ __('adminstaticword.gradebook') }}</h4>
      </div>
  </div>
</div>  
{{-- @if ($scheme == 0) --}}
<div class="card d-flex align-items-center justify-content-center mb-2">
    
    
    <div class="text-center">      
        <img class="w-75" src="{{ asset('images/default/no_slot.png') }}" alt="">
    </div>
    <h5 class="text-center mb-2">
        You can not view gradebook before applying marking scheme to course
    </h5>
    <p class="text-center">
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light"><i class="ti ti-plus me-1"></i>Marking Scheme</a>
    </p>
</div> 
{{-- @else --}}
<div class="row g-2 mb-2">
    <div class="col">
        <div class="accordion" id="accordionExample">
            <div class="card accordion-item">
                <h6 class="accordion-header" id="headingTwo">
                    <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                        <span id="accordionHeaderText">Select the following to get the list of students -</span>
                    </button>
                </h6>
                <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <div class="row justify-content-center1">
                            <div class="col-md-6 mb-2">
                                <label for="term_id">Term<span class="text-danger">*</span></label>
                                <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term">
                                    @foreach($terms as $term)
                                    <option value="{{$term->term_id}}" @if($term->term_id == $lest_term_id) selected @endif>{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="university_program_id">Program<span class="text-danger">*</span></label>
                                <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select">
                                    <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>
                                    @foreach($university_programs as $program)
                                    <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="course">Course<span class="text-danger">*</span></label>
                                <select id="course" name="course" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select">
                                    <option value="">Course</option>
                                    @foreach($courses as $key=>$value)
                                    <option value="{{$value->id}}">{{$value->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="section">Section<span class="text-danger">*</span></label>
                                <select id="section" name="section" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="All">
                                    <option value="">All</option>
                                    @foreach($sections as $key=>$value)
                                    <option value="{{$value->section_id}}">{{$value->name}}</option>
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
        <!-- Section Dropdown -->
        <div id = "sectionDropdown" class="row mt-3 d-none">
            <div class="col-md-3">
                <label for="selectedSection">Section<span class="text-danger">*</span></label>
                <select id="selectedSection" name="selectedSection" class="form-select select2">
                    <option value="">Select Section</option>
                    @foreach($sections as $key=>$value)
                    <option value="{{$value->section_id}}">{{$value->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <!-- DataTable Card -->
        <div id="dataTableCard" class="card mt-3 d-none">
            <div class="card-datatable table-responsive">
                <table class="datatables-ajax table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Physics quiz</th>
                            <th>Numericals</th>
                            <th>Mid Term Examiantion</th>
                            <th>Biology quiz</th>
                            <th>Viva</th>
                            <th>Lab Practicals</th>
                            <th>Total Percentage</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            
                        </tr>
                    </tbody>
                </table>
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

        // Event listeners for dropdown changes
        termSelect.addEventListener("change", updateAccordionHeader);
        programSelect.addEventListener("change", updateAccordionHeader);
        courseSelect.addEventListener("change", updateAccordionHeader);

        // Event listener for accordion collapse
        accordionCollapse.addEventListener("hidden.bs.collapse", updateAccordionHeader);

        // Reset header when accordion is expanded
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

            // Collapse the accordion programmatically
            const bootstrapCollapse = new bootstrap.Collapse(accordionCollapse, {
                toggle: false
            });
            bootstrapCollapse.hide();

            // Update the accordion header after collapsing
            updateAccordionHeader();

            // Show the section dropdown
            sectionDropdown.classList.remove("d-none");

            // Pre-select the section in the dropdown
            selectedSectionDropdown.value = sectionSelect.value;

            // Show the DataTable card
            dataTableCard.classList.remove("d-none");
        });
    });
</script>


<script>
var page = "student",
    // ajaxUrl = "{{route('grading-certificate.gradebook.index')}}";
</script>
<script src='{{asset(theme."assets/page/gradebook_index.js?v=".RELEASE_VERSION)}}'></script>
@endsection