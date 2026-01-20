@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('grading-certificate.marking-scheme') }}" class="text-black">{{__('adminstaticword.MarkingScheme')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.view'))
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

@elseif(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp


@endif
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row">
  <div class="col-md-12">
    <div class="d-flex gap-1 justify-content-start mb-2">
        <a href="{{route('grading-certificate.marking-scheme')}}" class="waves-effect waves-light text-muted mt-1" data-action="{{route('grading-certificate.marking-scheme')}}">
          <i class="fa-solid fa-arrow-left"></i>
        </a> 
    </div>
  </div>
</div>
<div class="row g-2 mb-2"> 
  <div class="card shadow-sm">
    <div class="card-header">
      <h5 class="mb-0">{{$markingSchemeName}}</h5>
    </div>
    <div class="card-body">
      <p style="font-size: 11px;">ASSESSMENT TYPES</p>
      <div class="d-flex gap-1 fs-tiny mb-2">
        <i class="tf-icons ti ti-clipboard-list fs-6"></i> Exam
        <i class="tf-icons ti ti-clock fs-6"></i> Quiz
        <i class="tf-icons ti ti-writing-sign fs-6"></i> Assignment
      </div>
      
      <div class="d-flex flex-wrap mb-3">
        @if(isset($mc_details['non_custom']) && !empty($mc_details['non_custom']))
          @foreach ($mc_details['non_custom'] as $val)
            <div class="card-wrapper" style="flex: 0 0 auto; margin: 0.5rem;">
              <div class="border card shadow-none">
                <div class="card-body waves-button d-flex align-items-center">
                  <div class="me-auto">
                    @if($val['nevigate_type'] == 'e')
                      <i class="tf-icons ti ti-clipboard-list"></i> {{$val['exam_type_mame']}}
                    @elseif($val['nevigate_type'] == 'a')
                      <i class="tf-icons ti ti-writing-sign"></i> Assignments                  
                    @else                  
                      <i class="tf-icons ti ti-clock"></i> Quizzes
                    @endif
                  </div>
                  @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
                    <button class="btn btn-sm btn-label-success mx-2">{{$val['weightage']}}%</button>
                  @else
                    <button class="btn btn-sm btn-label-success mx-2">{{$val['weightage']}}</button>
                  @endif
                  <a aria-controls="offcanvasEnd" class="side_modal_open" data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $val['tran_gc_marking_scheme_id'])}}?nevigate_type={{$val['nevigate_type']}}">
                    <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        @endif
      </div>

      @if(isset($mc_details['custom']) && !empty($mc_details['custom']))
        <div class="d-flex gap-1 fs-tiny mt-2 mb-2">
          <i class="tf-icons ti ti-settings fs-6"></i> Custom
        </div>
        <div class="d-flex flex-wrap">
          @foreach ($mc_details['custom'] as $val)
            <div class="card-wrapper" style="flex: 0 0 auto; margin: 0.5rem;">
              <div class="border card shadow-none">              
                <div class="card-body waves-button d-flex align-items-center">
                  <div class="me-auto">
                    <i class="tf-icons ti ti-settings"></i> {{$val['custom_name']}}
                  </div>
                  @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
                    <button class="btn btn-sm btn-label-success mx-2">{{$val['weightage']}}%</button>
                  @else
                    <button class="btn btn-sm btn-label-success mx-2">{{$val['weightage']}}</button>
                  @endif
                  @if(permissionCheck(['marking_scheme_rubrics_create_or_edit','All Permission']))
                  <a href="{{ $val['is_custom_marks_exist'] 
                                ? route('marking_scheme.create_rubric', ['tran_gc_marking_scheme_id' => $val['tran_gc_marking_scheme_id']]) 
                                : route('marking_scheme.create_rubric', ['tran_gc_marking_scheme_id' => $val['tran_gc_marking_scheme_id']]) }}"
                    data-title="Add Rubric"
                    class="me-2">
                    <span class="badge badge-center rounded-pill bg-primary bg-glow">
                      @if($val['is_custom_marks_exist'])
                          <i class="ti ti-pencil"></i>
                      @else
                          <i class="ti ti-plus"></i>
                      @endif
                    </span>
                  </a>
                  @endif

                  <a class="side_modal_open" data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $val['tran_gc_marking_scheme_id'])}}?nevigate_type={{$val['nevigate_type']}}">
                    <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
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
  var page = "Courses",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",
    tab_name = "{!! $active !!}",
    type = "{!! $active !!}",
    ajaxUrlMstCourse = "{!! $dt_ajax_urlMstcourse !!}",
    ajaxUrlMstCourse2 = "{!! $dt_ajax_url_mstCourse_new !!}",
    ajaxUpdateStatusUrl = "";
    document.getElementById('get_courses').addEventListener('click', function(e) {
    e.preventDefault(); 
    document.getElementById('results-container').style.display = 'block';
  });

  document.addEventListener("DOMContentLoaded", function () {
    const termSelect = document.getElementById("term_id");
    const programSelect = document.getElementById("university_program_id");
    const semesterSelect = document.getElementById("program_id");
    const accordionHeaderText = document.getElementById("accordionHeaderText");
    const accordionCollapse = document.getElementById("accordionTwo3");

    // Function to update the accordion header text
    function updateAccordionHeader() {
        const termText = termSelect.options[termSelect.selectedIndex]?.text || "Select a Term";
        const programText = programSelect.options[programSelect.selectedIndex]?.text || "Select a Program";
        const semesterText = semesterSelect.options[semesterSelect.selectedIndex]?.text || "Select a Semester";

        // Update the header text
        accordionHeaderText.innerHTML = `${termText} &bull; ${programText} &bull; ${semesterText}`;
    }

    // Event listeners for dropdown changes
    termSelect.addEventListener("change", updateAccordionHeader);
    programSelect.addEventListener("change", updateAccordionHeader);
    semesterSelect.addEventListener("change", updateAccordionHeader);

    // Event listener for accordion collapse
    accordionCollapse.addEventListener("hidden.bs.collapse", updateAccordionHeader);

    // Event listener for accordion expand
    accordionCollapse.addEventListener("shown.bs.collapse", function () {
        accordionHeaderText.innerHTML = "Select the following to get the list of active courses";
    });

    const getCoursesButton = document.getElementById("get_courses");
    getCoursesButton.addEventListener("click", function (e) {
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
<script src='{{asset(theme."assets/page/marking-scheme-apply-course.js?v=".RELEASE_VERSION)}}'></script>
@endsection