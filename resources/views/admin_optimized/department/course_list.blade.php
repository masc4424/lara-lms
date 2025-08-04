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
    @foreach($course_list as $key => $value)
     @php $j = 1;
     $total_credit = array_sum(array_column(json_decode(json_encode($value), true), 'course_credits'));
    @endphp
    <div class="accordion mt-3 accordion-bordered" id="accordionStyle<?=$i?>">      
      <div class="accordion-item card active accordion-inner">
        <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate">
          <button type="button" class="accordion-button " data-bs-toggle="collapse" data-bs-target="#accordionStyle<?=$i?>-<?=$i?>" aria-expanded="false" data-total-credit="(Credits: {{ $total_credit }})"> <!-- collapsed -->
            {{$key}}
          </button>
          <div>
          </div>
          <div>
            <button
              type="button"
              class="btn btn-label-primary btn-sm me-2 form-open d-inline-flex"
              data-action="{{ route('department.addSectionNumber', [$program_id,$value[0]->sem_id]) }}"
              data-title="Number Of Section">
              <i class="ti ti-plus me-1"></i>
              Number Of Section
            </button>
            <span class="badge rounded-pill bg-label-secondary me-2">Core - {{(int)$value[0]->number_of_core_course}}, Elective - {{(int)$value[0]->number_of_elective_course}}</span>
            @if(permissionCheck(['program_update','All Permission']))
              <button
                type="button"
                class="btn btn-label-primary btn-sm me-3 form-open d-inline-flex px-4"
                data-action="{{route('department.updateCourseCriteria',[$program_id,$value[0]->sem_id])}}"
                data-program="{{$program_id}}"
                data-semester="{{$value[0]->sem_id}}"
                data-title="Update Course Criteria">
                <i class="ti ti-plus me-1"></i>
                Update Course Criteria
              </button>
            @endif
          </div>
        </div>
        <div id="accordionStyle<?=$i?>-<?=$i?>" class="accordion-collapse collapse show accordion-inner-show" data-bs-parent="#accordionStyle<?=$i?>" style="">
          <div class="accordion-body">
            <div class="table-responsive">
              <table class="table table-bordered mb-2" border="0" cellpadding="0" cellspacing="0">
                <tbody>
                  <tr>
                    <td width="10%" class="text-center" rowspan="2"><b>SI No</b></td>
                    <td width="15%" class="text-center" rowspan="2"><b>Category Index</b></td>
                    <td width="15%" class="text-center" rowspan="2"><b>Paper code</b></td>
                    <td width="30%" class="text-center" rowspan="2"><b>Name of the paper</b></td>
                    <td width="20%" class="text-center" rowspan="2"><b>Core/Elective</b></td>
                    <td width="20%" class="text-center" rowspan="2"><b>No of Section</b></td>
                    <td class="text-center" colspan="4"><b>Periods per week</b></td>
                    <td width="10%" class="text-center" rowspan="2"><b>Credit</b></td>
                    <td width="10%" class="text-center" rowspan="2"><b>Action</b></td>
                  </tr>
                  <tr>
                    <td class="text-center"><b>L</b></td>
                    <td class="text-center"><b>T</b></td>
                    <td class="text-center"><b>P</b></td>
                    <td class="text-center"><b>Total</b></td>
                  </tr>
                  @php
                  $t=0;
                  $ct=0;
                  @endphp
                  @foreach($value as $course)
                  <tr>
                    <td class="text-center">{{$j}}</td>
                    <td class="text-center">{{$course->course_type_name}}</td>
                    <td class="text-center">{{$course->course_code}}</td>
                    <td class="text-center">{{$course->course_name}}</td>
                    <td class="text-center">{{$course->is_elective_course=='y' ? 'Elective' : 'Core'}}</td>
                    <td class="text-center">{{ $course->no_of_section ?? 0 }}
                      <a href="javascript:void(0);" 
                        class="form-open ms-1"
                        data-action="{{ route('department.updateSectionNumber', $course->university_program_course_id) }}"
                        data-title="Edit Number Of Section">
                        <i class="ti ti-pencil btn btn-label-primary btn-sm"></i>
                      </a>
                    </td>
                    <td class="text-center">{{ intval($course->l) }}</td>
                    <td class="text-center">{{ intval($course->t) }}</td>
                    <td class="text-center">{{ intval($course->p) }}</td>
                    @php
                    $t = $t+$course->l+$course->p+$course->t;
                    $ct = $ct+$course->course_credits;
                    @endphp
                    <td class="text-center">{{ intval($course->l+$course->p+$course->t) }}</td>
                    <td class="text-center">{{ intval($course->course_credits) }}</td>
                    <td class="text-center">
                      @if(permissionCheck(['delete_course_from_program','All Permission']))
                        <form class="form-delete-assign-course" id="form_delete_{{$course->university_program_course_id}}" data-title="{{$course->course_name}}" action="{{route('universityprogram.AssignCourseDelete', $course->university_program_course_id)}}" method="post">
                            {!! csrf_field() !!}
                          <small>
                            <button type="submit" class="btn btn-label-danger m-1 waves-effect delete-button"><i class="ti ti-trash me-1"></i></button>
                          </small>
                        </form>
                      @endif
                    </td>
                  </tr>
                  <?php $j++ ?>
                  @endforeach
                  <tr>
                    <td class="text-center" colspan="9"><b>TOTAL</b></td>
                    <td class="text-center"><b>{{intval($t)}}</b></td>
                    <td class="text-center"><b>{{intval($ct)}}</b></td>
                  </tr> 
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php $i++; ?>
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
          <a href="{{route('department.AssignNewCourse', $program_id)}}" class="btn btn-primary waves-effect waves-light"  
            data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.Assign') }}"> 
              <i class="ti ti-plus me-1"></i> {{ __('adminstaticword.assigned') }} {{ __('adminstaticword.New') }} {{ __('adminstaticword.course') }} 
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