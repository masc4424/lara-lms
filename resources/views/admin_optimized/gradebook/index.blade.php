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
          <h4 class="card-header">{{ __('adminstaticword.gradebook') }}</h4>
      </div>
  </div>
</div>
@if ($gd_scheme == 0)
<div class="card d-flex align-items-center justify-content-center mb-2">
  <h5 class="text-center mb-2 mt-4">You can not view gradebook before applying marking scheme to course</h5>
  <div class="text-center mb-2 mt-2"><img class="w-75" src="{{ asset('images/default/grading_illustration.png') }}" alt=""></div>
  <p class="text-center mb-4 mt-2">
    <a href="{{route('grading-certificate.marking-scheme')}}" class="btn btn-primary waves-effect waves-light"><i class="ti ti-plus me-1"></i>Marking Scheme</a>
  </p>
</div>
@else
<div class="row g-2 mb-2">
  <div class="col">
    <form>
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
                          <label for="term_id">Term <span class="text-danger">*</span></label>
                          <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTerm')}}">
                              @foreach($terms as $term)
                              <option value="{{$term->term_id}}" >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                              @endforeach
                          </select>
                      </div>
                      <div class="col-md-6 mb-2">
                          <label for="university_program_id">Program <span class="text-danger">*</span></label>
                          <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select" data-next-id="course_id" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}">
                              <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>

                          </select>
                      </div>
                      <div class="col-md-6 mb-2">
                          <label for="course">Course <span class="text-danger">*</span></label>
                          <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select" data-next-id="section_id" data-next-url="{{route('ajax.getSectionListByCourse')}}">
                              <option value="">Course</option>

                          </select>
                      </div>
                      <div class="col-md-6 mb-2">
                          <label for="section_id">Section </label>
                          <select id="section_id" name="section_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="All">
                            <option value="">All</option>

                          </select>
                      </div>
                  </div>
                  <div class="justify-content-center mt-3 text-center">
                      <a href="{{route('grading-certificate.gradebook.index')}}" class="btn btn-label-primary waves-effect">Reset</a>
                      <button type="submit" id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Get Students</button>
                  </div>
              </div>
          </div>
        </div>
      </div>
    </form>
    @if(isset($header_data) && !empty($header_data) && isset($msh_details) && !empty($msh_details))
      <div class="d-flex align-items-center mt-3 mb-3 gap-3">
        <div class="col-md-3">
          <select id="selectedSection" name="selectedSection" class="form-select select2">
            <option value="">Select Section</option>
            @foreach($sections as $key=>$value)
            <option value="{{$value->section_id}}">{{$value->name}}</option>
            @endforeach
          </select>
        </div>

        @foreach($instructors as $instructor)
        <div class="d-flex align-items-center rounded-3 bg-white px-3 py-2">
          <div class="avatar avatar-sm me-2">
            <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top">
                @php
                  // Extract the profile image and teacher name
                  $profileImg = $value_t['profile_img'] ?? null;
                  $instructorName = $instructor->full_name  ?? 'User';
                  
              @endphp

              @if($profileImg && ImageHelper::file_exists_check('profile_img/' . $profileImg))
                  @php
                      $imagePath = AWS_PATH_SHOW . '/profile_img/' . $profileImg;
                  @endphp
                  <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top">
                      <img src="{{ $imagePath }}" alt="Avatar" class="rounded-circle pull-up">
                  </div>
              @else
                  @php
                      $shortName = strtoupper(substr($instructorName, 0, 1));
                      $imagePath = default_user_profile_image($shortName, "rounded-circle pull-up");
                  @endphp
                  <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top">
                      {!! $imagePath !!}
                  </div>
              @endif
            </div>
          </div>
          <span>{{ $instructor->full_name }}</span>
        </div>
        @endforeach

        <div class="ms-auto d-flex align-items-center gap-3 bg-white rounded-3">
          @if(permissionCheck(['gradebook_show_percentage','All Permission']))             
            <label class="me-lg-n2 my-1 px-1 switch switch-primary switch-sm">
                <input type="checkbox" class="switch-input" id="gd_is_percentage" data-url="{{route('grading-certificate.gradebook.index')}}" {{ isset($percent) && $percent == "yes" ? 'checked' : '' }}>
                <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
              </span>
              <span class="switch-label"></span>
            </label>
            <p class="m-0 me-2">Show Percentage</p> 
          @endif
          |   
          @if(permissionCheck(['gradebook_scheme','All Permission']))             
            <a class="side_modal_open text-primary" 
              @if(isset($msh_details->gc_marking_scheme_header_id) && !empty($msh_details->gc_marking_scheme_header_id))
              data-action="{{ route('grading-certificate.gradebook.scheme-details-info', ['header_id' => $msh_details->gc_marking_scheme_header_id, 'course_id' => $course_id]) }}"
              @endif
            >
              <i class="ti ti-scale"></i> Schemes<i class="ti ti-chevron-right cursor-pointer"></i>
            </a>   
          @endif
        </div>

      </div>

      <h5>Student List</h5>
      <div id="dataTableCard" class="card mt-3">
        <div class="dt-action-buttons text-end m-3">
          <div class="dt-buttons btn-group flex-wrap">
            <div class="btn-group">
              @if(permissionCheck(['gradebook_export','All Permission']))             
                <button class="btn buttons-collection dropdown-toggle btn-primary" tabindex="0" aria-controls="studentTable" type="button" aria-haspopup="dialog" aria-expanded="false">
                  <span>
                    <i class="ti ti-file-export me-sm-1"></i>
                    <span class="d-none d-sm-inline-block">Export</span>
                  </span>
                  <span class="dt-down-arrow"></span>
                </button>
              @endif
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-between">
          <div>
              <h5></h5>
          </div>
        </div>
        <div class="card-datatable table-responsive">
            <table id="studentTable" class="datatables-basic table">
                <thead>
                    <tr>
                      @if(isset($header_data) && !empty($header_data))
                      @foreach ($header_data as $header)

                      @if($msh_details->is_show_in_details == 'y')
                        <th>{{$header->hader_name != null ? $header->hader_name : $header->mc_hader_name }}
                          @if($header->nevigate_type == "c")
                          <a href="javascript:void(0);" data-action="{{route('teacher.grading-certificate.marking-scheme.scheme-rubric-details-info', $header->tran_gc_marking_scheme_id)}}" class="text-primary side_modal_open"><i class="ti ti-info-circle text-muted"></i></a>
                          @endif
                        </th>
                      @else
                      <th>{{ $header->mc_hader_name }}</th>
                      @endif
                      @endforeach
                      @endif
                    </tr>
                </thead>
                <tbody>
                    @if(isset($gd_student_list) && !empty($gd_student_list))
                    @foreach ($gd_student_list as $students)
                    <tr>

                      @foreach ($students as $value)

                        @if ($value->nevigate_type == 'stu')
                        @php
                        $studen_info = explode('|', $value->igd_get_score);

                        @endphp

                        <td class="d-flex align-items-center">
                            <img
                            src="{{ asset('images/default/user.png') }}"
                            alt="Theresa Webb"
                            class="rounded-circle me-3"
                            style="width: 20px; height: 20px; object-fit: cover;">
                            <div>
                            <div>{{$studen_info[0]}}</div>
                            <small class="text-muted">{{$studen_info[1]}}</small>
                            </div>
                        </td>


                        @else
                        <!-- <td>{{ $value->igd_get_score != null ? $value->igd_get_score : "--" }}</td> -->
                        <td>
                          @if($value->nevigate_type == "tot")
                            {{ $value->igd_get_score != null ? $value->igd_get_score : "-" }}

                            @elseif($value->nevigate_type == "gre")
                            {{ $value->igd_get_score != null ? $value->igd_get_score : "-" }}
                          
                          @else

                            @if(isset($percent) && $percent == 'yes')                               

                              {{ $value->igd_get_score != null ? ($value->igd_get_score*100)/$value->weightage .'%' : "-" }}

                            @else
                              <!-- {{ $value->igd_get_score != null ? $value->igd_get_score.'/'.$value->weightage : "-" }} -->
                              {!! $value->igd_get_score != null ? '<div style="font-size: 18px; display: inline-block;">'.$value->igd_get_score.'</div><span>/'.round($value->weightage).'</span>' : "-" !!}
                            @endif

                          @endif
                        </td>
                        @endif

                      @endforeach

                    </tr>
                    @endforeach
                    @endif

                </tbody>
            </table>
        </div>
      </div>

    @else    
      @if(isset($course_id) && !empty($course_id))
        <div class="card">
          <div class="card-body text-center d-flex flex-column align-items-center justify-content-center vh-50">
            <h5>No gradebook data found.</h5>
            <img src="{{ asset('images/default/marking_scheme.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
            
          </div>
        </div>
      @endif

    @endif
  </div>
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
<!-- <script>
    document.addEventListener("DOMContentLoaded", function () {
        const termSelect = document.getElementById("term_id");
        const programSelect = document.getElementById("university_program_id");
        const courseSelect = document.getElementById("course_id");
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
</script> -->

<script>
    var columns = [0,1];
    var title = '';
  </script>
<script src='{{asset(theme."assets/page/gradebook_index.js?v=".RELEASE_VERSION)}}'></script>
@endsection
