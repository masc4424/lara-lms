@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Account Management</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('department.index')}}">Department</a>
</li>
<li class="breadcrumb-item">
  {{__('adminstaticword.university_program')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Courses'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
<style>
.accordion-button::before {
    flex-shrink: 0;
    width: var(--bs-accordion-btn-icon-width);
    height: var(--bs-accordion-btn-icon-width);
    content: "";
    margin-right:5px;
    background-image: var(--bs-accordion-btn-icon);
    background-repeat: no-repeat;
    background-size: var(--bs-accordion-btn-icon-width);
    transition: var(--bs-accordion-btn-icon-transition);
}
.accordion-button:not(.collapsed)::before {
    background-image: var(--bs-accordion-btn-active-icon);
    transform: var(--bs-accordion-btn-icon-transform);
}
.accordion-button::after {
  display:none
}
.accordion.accordion-without-arrow .accordion-button::before {
  background-image: none !important;
  width: 0px;
}
</style>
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

@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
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
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      @if(!empty($course_list))
        <h5 class="card-header">{{__('adminstaticword.Courses')}}
          {{$program_name}}
        </h5>
      @endif
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(!empty($course_list))
          @if(permissionCheck(['courseList_print','All Permission']))
            <a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light" id="printsection"> 
              <i class="ti ti-file-description me-1"></i> {{ __('adminstaticword.Print') }} 
            </a>
          @endif
        @endif
        @if(!empty($course_list))
          @if(permissionCheck(['assign_course_to_program','All Permission']))
            <a href="{{route('department.AssignNewCourse', $program_id)}}" class="btn btn-primary waves-effect waves-light"     
              data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.Assign') }}"> 
              <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.assigned') }} {{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} 
            </a>
          @endif
        @endif       
      </div>
    </div>
  </div>
</div>
<div class="col-md" id="printarea">
  @if(!empty($course_list))
    @php $i = 1; @endphp
    @foreach($course_list as $semesterName => $semesterData)
      @php 
        $total_credit = 0;
        foreach ($semesterData as $electiveType) {
          foreach ($electiveType as $group) {
            foreach ($group as $course) {
              $total_credit += $course->course_credits ?? 0;
            }
          }
        }

        $firstElectiveType = reset($semesterData);
        $firstGroup = reset($firstElectiveType);
        $firstCourse = reset($firstGroup); 
      @endphp

      <div class="accordion mt-3 accordion-bordered" id="accordionStyle{{$i}}">      
        <div class="accordion-item card active accordion-inner">
          <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionStyle{{$i}}-{{$i}}" aria-expanded="false" data-total-credit="(Credits: {{ $total_credit }})">
              {{ $semesterName }}
            </button>

            <div class="ms-auto d-flex align-items-center">
              @if(permissionCheck(['program_add_elective_groups','All Permission']))
              <form class="add-elective-group" 
                action="{{ route('department.addElectiveGroups', [$program_id, $firstCourse->sem_id]) }}" 
                method="post">
                {!! csrf_field() !!}
                <small>
                  <button type="submit" class="btn btn-label-primary btn-sm me-3 waves-effect add-button">
                    <i class="ti ti-plus me-1"></i>
                    Elective Groups
                  </button>
                </small>
              </form>
              @endif
              @if(permissionCheck(['program_add_section_no','All Permission']))
              <button
                type="button"
                class="btn btn-label-primary btn-sm me-2 form-open"
                data-action="{{ route('department.addSectionNumber', [$program_id,$firstCourse->sem_id]) }}"
                data-title="Number Of Section">
                <i class="ti ti-plus me-1"></i>
                Number Of Section
              </button>
              @endif

              <span class="badge rounded-pill bg-label-secondary me-2">
                Core - {{ (int) $firstCourse->number_of_core_course }}, Elective - {{ (int) $firstCourse->number_of_elective_course }}
              </span>

              @if(permissionCheck(['program_update','All Permission']))
                <button
                  type="button"
                  class="btn btn-label-primary btn-sm me-3 form-open px-4"
                  data-action="{{ route('department.updateCourseCriteria',[$program_id,$firstCourse->sem_id]) }}"
                  data-program="{{ $program_id }}"
                  data-semester="{{ $firstCourse->sem_id }}"
                  data-title="Update Course Criteria">
                  <i class="ti ti-plus me-1"></i>
                  Update Course Criteria
                </button>
              @endif
            </div>
          </div>

          <div id="accordionStyle{{$i}}-{{$i}}" class="accordion-collapse collapse show accordion-inner-show" data-bs-parent="#accordionStyle{{$i}}">
            <div class="accordion-body">
              <div class="table-responsive">
                <h6 class="mt-3">Core</h6>
                <table class="table table-bordered mb-2">
                  <thead>
                    <tr>
                      <th class="text-center">ACTION</th>
                      <th class="text-center">COURSE</th>
                      <th class="text-center">COURSE CODE</th>
                      <th class="text-center">CATEGORY</th>
                      <th class="text-center">NO. OF SECTIONS</th>
                      <th class="text-center">L</th>
                      <th class="text-center">T</th>
                      <th class="text-center">P</th>
                      <th class="text-center">TOTAL</th>
                      <th class="text-center">CREDIT</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                    @php 
                      $t = 0; $ct = 0; 
                      $core_courses = $semesterData['n']['cc'] ?? [];
                    @endphp
                    @foreach($core_courses as $course)
                      <tr>
                        <td class="text-center">
                          <div class="d-flex">
                            @if(permissionCheck(['delete_course_from_program','All Permission']))
                              <form class="form-delete-assign-course" id="form_delete_{{$course->university_program_course_id}}" data-title="{{$course->course_name}}" action="{{ route('universityprogram.AssignCourseDelete', $course->university_program_course_id) }}" method="post">
                                {!! csrf_field() !!}
                                <small>
                                  <button type="submit" class="btn btn-label-danger m-1 waves-effect delete-button">
                                    <i class="ti ti-trash me-1"></i>
                                  </button>
                                </small>
                              </form>
                            @endif
                            <div class="d-inline-block my-2">
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="text-primary ti ti-dots-vertical"></i>
                              </a>
                              <div class="dropdown-menu dropdown-menu-end m-0">
                                {{-- <a class="dropdown-item form-open" 
                                  href="javascript:void(0);" 
                                  data-action="{{ route('universityprogram.move', $course->university_program_course_id) }}"
                                  data-title="Move to another elective group - {{ $course->course_name }}">
                                  Move to another elective group
                                </a> --}}
                                @if(permissionCheck(['print_program_course_details','All Permission']))
                                <a class="dropdown-item" href="{{ route('universityprogram.print', $course->university_program_course_id) }}" target="_blank">
                                  Print Details
                                </a>
                                @endif
                              </div>
                            </div>
                          </div>
                        </td>
                        <td class="text-center">{{ $course->course_name }}</td>
                        <td class="text-center">{{ $course->course_code }}</td>
                        <td class="text-center">{{ $course->course_type_name }}</td>
                        <td class="text-center">
                          {{ $course->no_of_section ?? 0 }}
                          @if(permissionCheck(['program_individual_course_update_section','All Permission']))
                          <a href="javascript:void(0);" class="form-open ms-1"
                             data-action="{{ route('department.updateSectionNumber', $course->university_program_course_id) }}"
                             data-title="Edit Number Of Section">
                            <i class="ti ti-edit btn btn-label-primary btn-sm"></i>
                          </a>
                          @endif
                        </td>
                        <td class="text-center">{{ $course->l ?? 0 }}</td>
                        <td class="text-center">{{ $course->t ?? 0 }}</td>
                        <td class="text-center">{{ $course->p ?? 0 }}</td>
                        @php
                          $t += ($course->l ?? 0) + ($course->t ?? 0) + ($course->p ?? 0);
                          $ct += $course->course_credits ?? 0;
                        @endphp
                        <td class="text-center">{{ ($course->l ?? 0) + ($course->t ?? 0) + ($course->p ?? 0) }}</td>
                        <td class="text-center">{{ $course->course_credits ?? 0 }}</td>
                      </tr>
                    @endforeach
                    <tr>
                      <td class="text-center" colspan="8"><b>TOTAL</b></td>
                      <td class="text-center"><b>{{ $t }}</b></td>
                      <td class="text-center"><b>{{ $ct }}</b></td>
                    </tr>
                  </tbody>
                </table>

                @php 
                  $elective_types = $semesterData['y'] ?? []; 
                @endphp

                @foreach($elective_types as $electiveName => $electiveCourses) 
                  @php 
                    $firstCourse = $electiveCourses[0] ?? null; 
                    $t = 0; 
                    $ct = 0;
                    $isEmpty = isset($firstCourse->is_empty_group) && $firstCourse->is_empty_group;
                  @endphp

                  <div class="card mb-4 p-0">
                    <div class="card-header d-flex justify-content-between align-items-center px-0 mt-xxl-n4">
                      <h6 class="mb-0"> Elective - {{ $firstCourse->alpha_group_name ?? '' }} </h6>
                        
                      <div class="d-flex align-items-center gap-2">
                        @if(permissionCheck(['delete_elective_from_program','All Permission']))
                        <form class="form-delete-elective-group" id="form_delete_group_{{ $firstCourse->elective_group_id ?? ''}}" 
                          data-title="Elective - {{ $firstCourse->elective_group_name ?? '' }}" 
                          action="{{ route('universityprogram.elective_group_delete', [$program_id, $firstCourse->sem_id, $firstCourse->elective_group_id ?? '']) }}" 
                          method="post">
                          {!! csrf_field() !!}
                          <small>
                            <button type="submit" class="btn btn-label-danger btn-sm me-3 waves-effect delete-button">
                              <i class="ti ti-trash me-1"></i> Elective - {{ $firstCourse->alpha_group_name ?? '' }}
                            </button>
                          </small>
                        </form>
                        @endif

                        @if(permissionCheck(['update_program_elective','All Permission']))
                        <button type="button" class="btn btn-label-primary btn-sm me-3 form-open" 
                          data-action="{{ route('universityprogram.elective_group_update', [$program_id, $firstCourse->sem_id, $firstCourse->elective_group_id]) }}" 
                          data-title="Update Elective Group" 
                          data-program="{{ $program_id }}" 
                          data-semester="{{ $firstCourse->sem_id }}"
                          data-id="{{ $firstCourse->elective_group_id }}">
                          <i class="ti ti-edit me-1"></i> Elective - {{ $firstCourse->no_selectrive_subject ?? '1' }}
                        </button>
                        @endif
                      </div>
                    </div>

                    @if(!$isEmpty)
                      <div class="card-body p-0">
                        <table class="table table-bordered mb-0">
                          <thead>
                            <tr>
                              <th class="text-center">ACTION</th>
                              <th class="text-center">COURSE</th>
                              <th class="text-center">COURSE CODE</th>
                              <th class="text-center">CATEGORY</th>
                              <th class="text-center">NO. OF SECTIONS</th>
                              <th class="text-center">L</th>
                              <th class="text-center">T</th>
                              <th class="text-center">P</th>
                              <th class="text-center">TOTAL</th>
                              <th class="text-center">CREDIT</th>
                              {{-- <th class="text-center">ACTION</th> --}}
                            </tr>
                          </thead>

                          <tbody>
                            @foreach($electiveCourses as $course)
                              @if(!isset($course->is_empty_group))
                                @php 
                                  $t += ($course->l ?? 0) + ($course->t ?? 0) + ($course->p ?? 0); 
                                  $ct += $course->course_credits ?? 0; 
                                @endphp

                                <tr>
                                  <td class="text-center">
                                    <div class="d-flex">
                                      @if(permissionCheck(['delete_course_from_program','All Permission']))
                                        <form class="form-delete-assign-course" 
                                          id="form_delete_{{ $course->university_program_course_id }}" 
                                          data-title="{{ $course->course_name }}" 
                                          action="{{ route('universityprogram.AssignCourseDelete', $course->university_program_course_id) }}" 
                                          method="post">
                                          {!! csrf_field() !!}
                                          <small>
                                            <button type="submit" class="btn btn-label-danger m-1 waves-effect delete-button">
                                              <i class="ti ti-trash me-1"></i>
                                            </button>
                                          </small>
                                        </form>
                                      @endif

                                      <div class="d-inline-block my-2">
                                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                          <i class="text-primary ti ti-dots-vertical"></i>
                                        </a>

                                        <div class="dropdown-menu dropdown-menu-end m-0">
                                          @if(permissionCheck(['move_program_course_to_another_elective_group','All Permission']))
                                          <a class="dropdown-item form-open" href="javascript:void(0);" 
                                            data-action="{{ route('universityprogram.move', $course->university_program_course_id) }}" 
                                            data-title="Move to another elective group - {{ $course->course_name }}">
                                              Move to another elective group
                                          </a>
                                          @endif
                                          @if(permissionCheck(['print_program_course_details','All Permission']))
                                          <a class="dropdown-item" href="{{ route('universityprogram.print', $course->university_program_course_id) }}" target="_blank">
                                            Print Details
                                          </a>
                                          @endif
                                        </div>
                                      </div>
                                    </div>
                                  </td>
                                  <td class="text-center">{{ $course->course_name }}</td>
                                  <td class="text-center">{{ $course->course_code }}</td>
                                  <td class="text-center">{{ $course->course_type_name ?? '-' }}</td>
                                  <td class="text-center">
                                    {{ $course->no_of_section ?? 0 }}
                                    @if(permissionCheck(['program_individual_course_update_section','All Permission']))
                                    <a href="javascript:void(0);" class="form-open ms-1" 
                                      data-action="{{ route('department.updateSectionNumber', $course->university_program_course_id) }}" 
                                      data-title="Edit Number Of Section">
                                        <i class="ti ti-edit btn btn-label-primary btn-sm"></i>
                                    </a>
                                    @endif
                                  </td>
                                  <td class="text-center">{{ $course->l ?? 0 }}</td>
                                  <td class="text-center">{{ $course->t ?? 0 }}</td>
                                  <td class="text-center">{{ $course->p ?? 0 }}</td>
                                  <td class="text-center">{{ ($course->l ?? 0) + ($course->t ?? 0) + ($course->p ?? 0) }}</td>
                                  <td class="text-center">{{ $course->course_credits ?? 0 }}</td>
                                  {{-- <td class="text-center">
                                    <div class="d-flex">
                                      @if(permissionCheck(['delete_course_from_program','All Permission']))
                                        <form class="form-delete-assign-course" 
                                          id="form_delete_{{ $course->university_program_course_id }}" 
                                          data-title="{{ $course->course_name }}" 
                                          action="{{ route('universityprogram.AssignCourseDelete', $course->university_program_course_id) }}" 
                                          method="post">
                                          {!! csrf_field() !!}
                                          <small>
                                            <button type="submit" class="btn btn-label-danger m-1 waves-effect delete-button">
                                              <i class="ti ti-trash me-1"></i>
                                            </button>
                                          </small>
                                        </form>
                                      @endif

                                      <div class="d-inline-block my-2">
                                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                          <i class="text-primary ti ti-dots-vertical"></i>
                                        </a>

                                        <div class="dropdown-menu dropdown-menu-end m-0">
                                          @if(permissionCheck(['move_program_course_to_another_elective_group','All Permission']))
                                          <a class="dropdown-item form-open" href="javascript:void(0);" 
                                            data-action="{{ route('universityprogram.move', $course->university_program_course_id) }}" 
                                            data-title="Move to another elective group - {{ $course->course_name }}">
                                              Move to another elective group
                                          </a>
                                          @endif
                                          @if(permissionCheck(['print_program_course_details','All Permission']))
                                          <a class="dropdown-item" href="{{ route('universityprogram.print', $course->university_program_course_id) }}" target="_blank">
                                            Print Details
                                          </a>
                                          @endif
                                        </div>
                                      </div>
                                    </div>
                                  </td> --}}
                                </tr>
                              @endif
                            @endforeach

                            @if($t > 0 || $ct > 0)
                              <tr>
                                <td class="text-center" colspan="8"><b>TOTAL</b></td>
                                <td class="text-center"><b>{{ $t }}</b></td>
                                <td class="text-center"><b>{{ $ct }}</b></td>
                              </tr>
                            @endif
                          </tbody>
                        </table>
                      </div>
                    @endif
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
      @php $i++; @endphp
    @endforeach

  @else
    <div class="card text-center mb-3">
      <div class="card-body">
        <div class="d-flex flex-column align-items-center justify-content-center vh-50">
          <img src="{{ asset('images/default/no_course.png') }}" alt="No Courses Assigned" class="img-fluid w-20 mb-4">
        </div>
        <h5 class="card-title">No courses assigned in programs.</h5>
        @if(permissionCheck(['assign_course_to_program','All Permission']))
          <p class="card-text">Click on the button below to assign courses.</p>
          <a href="{{route('department.AssignNewCourse', $program_id)}}" class="btn btn-primary waves-effect waves-light">
            <i class="ti ti-plus me-1"></i> Assign New Course
          </a>
        @endif
      </div>
    </div>
  @endif
</div>

<div id="hidden-print-div" class="disabled"></div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script type="text/javascript">
  $('#printsection').on('click', function () {
  $('#printarea .accordion-inner').addClass('active');  
  $('.accordion-inner-show').addClass('show');
  var pdf_header_title = '{{$program_name}}';
  var pdf_header_title_wrapper = '<div class="text-center pdf-header"><h4 class="card-title mb-0">'+ pdf_header_title +'</h4><hr /></div>';
  var old_html = $("#printarea").html();
  var new_html = pdf_header_title_wrapper + old_html;
  // Add custom CSS for the PDF page
  var custom_css = '<style>';
  custom_css += '#hidden-print-div #exam_result_show {display: none !important;}'; // Add your custom styles here
  custom_css += '#hidden-print-div #view-exam-paper {display: none !important;}'; // Add your custom styles here
  custom_css += '.accordion.accordion-bordered .accordion-item {border-color: #ffffff00 !important;}'; // Add your custom 
  custom_css += '</style>';
  // Include the custom CSS in the new HTML content
  new_html = custom_css + new_html;
  $("#hidden-print-div").html(new_html);
  $("#hidden-print-div").print();
});
</script>
<script src='{{asset(theme."assets/page/department_program.js?v=".RELEASE_VERSION)}}'></script>
<script type="text/JavaScript" src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.0/jQuery.print.js"></script>
@endsection