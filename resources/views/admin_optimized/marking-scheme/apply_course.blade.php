@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.MarkingScheme')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Applytocourses'))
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
    <div class="d-flex gap-1 justify-content-start">
        <a href="{{route('grading-certificate.marking-scheme')}}" class="waves-effect waves-light text-muted mt-1" data-action="{{route('grading-certificate.marking-scheme')}}">
          <i class="fa-solid fa-arrow-left"></i>
        </a> 
        <h4>Apply marking scheme to courses</h4>
    </div>
  </div>
</div>
<h6 class="fw-lighter">SCHEME DETAILS</h6>
<div class="row g-2 mb-2"> 
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item d-flex justify-content-between">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          
          {{$markingSchemeName}}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">            
          <p style="font-size: 11px;">ASSESSMENT TYPES</p>
          <div class="d-flex gap-1 fs-tiny">
            <i class="tf-icons ti ti-clipboard-list fs-6"></i> Exam
            <i class="tf-icons ti ti-clock fs-6"></i> Quiz
            <i class="tf-icons ti ti-writing-sign fs-6"></i> Assignment
          </div>
          
          <div class="d-flex gap-3">
            @if(isset($mc_details['non_custom']) && !empty($mc_details['non_custom']))
            {{-- @foreach ($mc_details['non_custom'] as $val)
              <div class="border card mt-2 shadow-none">
                <div class="card-body waves-button">

                  @if($val['nevigate_type'] == 'e')
                  <i class="tf-icons ti ti-clipboard-list"></i>  {{$val['exam_type_mame']}}
                  @elseif($val['nevigate_type'] == 'a')
                  <i class="tf-icons ti ti-writing-sign"></i> Assignments                  
                  @else                  
                  <i class="tf-icons ti ti-clock"></i> Quizzes
                  @endif

                  <button class="btn btn-sm btn-label-success mx-2">{{$val['weightage']}}%</button>
 
                  <a aria-controls="offcanvasEnd" class="side_modal_open"  data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $val['tran_gc_marking_scheme_id'])}}?nevigate_type={{$val['nevigate_type']}}">
                    <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
                  </a>
                </div>
              </div>
            @endforeach --}}
            <div class="d-flex flex-wrap">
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
            </div>
            
            @endif

            


          </div>
          @if(isset($mc_details['custom']) && !empty($mc_details['custom']))
            <div class="d-flex gap-1 fs-tiny mt-2">
              <i class="tf-icons ti ti-settings fs-6"></i> Custom
            </div>
            <div class="d-flex gap-3">
              {{-- @foreach ($mc_details['custom'] as $val)
              <div class="border card mt-2 shadow-none">              
                <div class="card-body waves-button">
                  <i class="tf-icons ti ti-settings"></i>  {{$val['custom_name']}}
                  <button class="btn btn-sm btn-label-success mx-2">{{$val['weightage']}}%</button>
                  <a class="side_modal_open" data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $val['tran_gc_marking_scheme_id'])}}?nevigate_type={{$val['nevigate_type']}}">
                    <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
                  </a>
                </div>
              </div>
              @endforeach --}}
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
                        <a class="side_modal_open" data-action="{{route("grading-certificate.marking-scheme.scheme-details-info", $val['tran_gc_marking_scheme_id'])}}?nevigate_type={{$val['nevigate_type']}}">
                          <span class="badge badge-center rounded-pill bg-label-primary"><i class="ti ti-chevron-right"></i></span>
                        </a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>



@if(isset($terms) && !empty($terms))
<h6 class="fw-lighter mt-2">COURSES</h6>
<div class="card px-4">
  <div class="card-body mb-xl-n4">
    <div class="row">
      <div class="col-xl-12">
        <div class="nav-align-top  mb-4">
          <ul class="nav nav-tabs nav-fill" role="tablist">
            
          {{-- <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$active != 'new' ?  'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-home"
                data-table="1"
                aria-controls="navs-justified-home"
                aria-selected="true">
                Assigned courses ({{$assignedcoursescount}})  
              </button>
            </li>
            @if(permissionCheck(['marking_scheme_assign_course','All Permission']))
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$active == 'new' ?  'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-profile"
                data-table="2"
                aria-controls="navs-justified-profile"
                aria-selected="false">
                Select New Courses
              </button>
            </li>
            @endif
            --}}
            
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$active != 'new' ?  'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-home1"
                data-table="3"
                aria-controls="navs-justified-home1"
                aria-selected="ture">
                Assigned course Masters ({{$assignedMstcoursescount}})  
              </button>
            </li>
            
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$active == 'new' ?  'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-profile1"
                data-table="4"
                aria-controls="navs-justified-profile1"
                aria-selected="false">
                Select New Course Masters
              </button>
            </li>


            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
          </ul>
          <div class="tab-content px-0">

            {{-- <div class="tab-pane fade  {{$active != 'new' ?  'show active' : ''}}" id="navs-justified-home" role="tabpanel">
              <div class="row g-2 mb-2 mt-2">
                <div class="col">
                  <form id="delete-mst-courses-form" method="POST" action="{{ route('grading-certificate.marking-scheme.course_delete', $mch_id) }}" data-title="Remove Marking Scheme from Course">
                      @csrf
                      @if(permissionCheck(['marking_scheme_remove_course','All Permission']))
                        <div class="d-flex mt-2 mb-2">
                            <button type="submit" class="btn btn-label-danger waves-effect waves-light float-end action-button" id="remove_mstcoursebtn" disabled>
                                <i class="ti ti-trash"></i>
                                {{ __("adminstaticword.remove") }}
                            </button>
                        </div>
                      @endif
                      <div class="mt-3">
                          <div class="card-datatable table-responsive border">
                              <table class="datatables-ajax-1 table">
                                  <thead>
                                      <tr>
                                          <th></th>
                                          <th>{{ __('adminstaticword.Code') }}</th>
                                          <th>{{ __('adminstaticword.Course') }}</th>
                                          <th>{{ __('adminstaticword.Program') }}</th>
                                          <th>{{ __('adminstaticword.Semester') }}</th>
                                      </tr>
                                  </thead>
                              </table>
                          </div>
                      </div>
                  </form>
                </div>
              
              </div>
            </div>

            <div class="tab-pane fade  {{$active == 'new' ?  'show active' : ''}}" id="navs-justified-profile" role="tabpanel">
              <div class="row g-2 mb-2 mt-2">
                <div class="col">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item border">
                      <h6 class="accordion-header" id="headingTwo2">
                        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo3" aria-expanded="true" aria-controls="accordionTwo">
                          <span id="accordionHeaderText">Select the following to get the list of active courses</span>
                        </button>
                      </h6>
                      <div id="accordionTwo3" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <form name="searchFrm" id="searchFrm">
                            <div class="row justify-content-center">
                              <div class="col-md-4 mb-2">
                                <label for="term_id">Term <span class="text-danger">*</span></label>
                                <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-id="term_id" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTerm')}}">
                                    @foreach($terms as $term)
                                    <option value="{{$term->term_id}}" @if($term->term_id == $lest_term_id) selected @endif>{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                                    @endforeach
                                </select>
                              </div>
                              <div class="col-md-4 mb-2">
                                  <label for="university_program_id">Program </label>
                                  <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select" data-next-id="program_id" data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}">
                                      <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>
                                      @foreach($university_programs as $program)
                                      <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                                      @endforeach
                                  </select>
                              </div>
                              <div class="col-md-4 mb-2">
                                <div class="form-group mb-3">
                                  <label for="program_id">{{ __('adminstaticword.Semesters') }}</label>
                                  <select id="program_id" name="program_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                                    <option value="">All {{ __('adminstaticword.Semesters') }}</option>
                                    @php $selected_program_id = isset($user_semester_term['program_id']) ? $user_semester_term['program_id'] : old('program_id'); @endphp
                                    @if($semester)
                                      @foreach($semester as $value)
                                      <option value="{{$value->program_id}}" {{($selected_program_id==$value->program_id) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                                      @endforeach
                                    @endif
                                  </select>
                                </div>
                              </div>  
                            </div>
                            <div class="justify-content-center mt-3 text-center">
                              <button type="reset" id="reset" class="btn btn-label-primary waves-effect">Reset</button>
                              <button type="button" id="get_courses" name="get_courses" class="btn btn-primary waves-effect waves-light text-white m-1">Get Courses</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <div class="mt-3" id="results-container" style="display: none;">
                    <form action="{{route('grading-certificate.marking-scheme.assign_course', $mch_id) }}" method="POST" id="newfrom" enctype="multipart/form-data">
                      {{ csrf_field() }}
                      <input type="hidden" name="gc_marking_scheme_header_id" value="{{$mch_id}}">
                      <div class="card-datatable table-responsive">
                        <table class="datatables-ajax-2 table border">
                          <thead>
                            <tr>
                              <th></th>
                              <th>{{ __('adminstaticword.Code') }}</th>
                              <th>{{ __('adminstaticword.Course') }}</th>
                              <th>{{ __('adminstaticword.Program') }}</th>
                              <th>{{ __('adminstaticword.Semester') }}</th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      <div class="d-flex gap-3 justify-content-end mb-3 mt-2 me-2">
                        <button type="reset" class="btn btn-outline-primary waves-effect">Clear All</button>
                        <button type="submit" name="submit" value="submit" class="btn btn-primary waves-effect action-button" disabled>Apply</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div> --}}

            <!-- ======================== -->

            <div class="tab-pane fade  {{$active != 'new' ?  'show active' : ''}}"  id="navs-justified-home1" role="tabpanel">
              <div class="row g-2 mb-2 mt-2">
                <div class="col">
                  <form id="delete-courses-form" method="POST" action="{{ route('grading-certificate.marking-scheme.mst_course_delete', $mch_id) }}" data-title="Remove Marking Scheme from Course">
                      @csrf
                      @if(permissionCheck(['marking_scheme_remove_course','All Permission']))
                        <div class="d-flex mt-2 mb-2">
                            <button type="submit" class="btn btn-label-danger waves-effect waves-light float-end action-button" id="remove_coursebtn" disabled>
                                <i class="ti ti-trash"></i>
                                {{ __("adminstaticword.remove") }}
                            </button>
                        </div>
                      @endif
                      <div class="mt-3">
                          <div class="card-datatable table-responsive border">
                              <table class="datatables-ajax-3 table">
                                  <thead>
                                      <tr>
                                          <th></th>
                                          <th>{{ __('adminstaticword.Code') }}</th>
                                          <th>{{ __('adminstaticword.Course') }}</th>
                                      </tr>
                                  </thead>
                              </table>
                          </div>
                      </div>
                  </form>
                </div>
              
              </div>
            </div>

            <div class="tab-pane fade  {{$active == 'new' ?  'show active' : ''}} " id="navs-justified-profile1" role="tabpanel">
              <div class="row g-2 mb-2 mt-2">
                <div class="col">
                  <!-- <div class="accordion" id="accordionExample">
                    <div class="accordion-item border">
                      <h6 class="accordion-header" id="headingTwo2">
                        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo3" aria-expanded="true" aria-controls="accordionTwo">
                          <span id="accordionHeaderText">Select the following to get the list of course Masters</span>
                        </button>
                      </h6>
                      <div id="accordionTwo3" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <form name="searchFrm" id="searchFrm">
                            <div class="row justify-content-center">
                              
                              <div class="col-md-4 mb-2">
                                  <label for="university_program_id">Program </label>
                                  <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select" data-next-id="program_id" data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}">
                                      <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>
                                      @foreach($university_programs as $program)
                                      <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                                      @endforeach
                                  </select>
                              </div>
                              <div class="col-md-4 mb-2">
                                <div class="form-group mb-3">
                                  <label for="program_id">{{ __('adminstaticword.Semesters') }}</label>
                                  <select id="program_id" name="program_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                                    <option value="">All {{ __('adminstaticword.Semesters') }}</option>
                                    @php $selected_program_id = isset($user_semester_term['program_id']) ? $user_semester_term['program_id'] : old('program_id'); @endphp
                                    @if($semester)
                                      @foreach($semester as $value)
                                      <option value="{{$value->program_id}}" {{($selected_program_id==$value->program_id) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                                      @endforeach
                                    @endif
                                  </select>
                                </div>
                              </div>  


                            </div>
                            <div class="justify-content-center mt-3 text-center">
                              <button type="reset" id="reset" class="btn btn-label-primary waves-effect">Reset</button>
                              <button type="button" id="get_courses" name="get_courses" class="btn btn-primary waves-effect waves-light text-white m-1">Get Courses</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div> -->
                  
                  <div class="mt-3" id="results-container" >
                    <form action="{{route('grading-certificate.marking-scheme.assign_course_master', $mch_id) }}" method="POST" id="newfrom" enctype="multipart/form-data">
                      {{ csrf_field() }}
                      <input type="hidden" name="gc_marking_scheme_header_id" value="{{$mch_id}}">
                      <div class="card-datatable table-responsive">
                        <table class="datatables-ajax-4 table border">
                          <thead>
                            <tr>
                              <th></th>
                              <th>{{ __('adminstaticword.Code') }}</th>
                              <th>{{ __('adminstaticword.Course') }}</th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      <div class="d-flex gap-3 justify-content-end mb-3 mt-2 me-2">
                        <button type="reset" class="btn btn-outline-primary waves-effect">Clear All</button>
                        <button type="submit" name="submit" value="submit" class="btn btn-primary waves-effect action-button" disabled>Apply</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <!-- ======================== -->
            
            
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@else
<div class="card">
  <div class="card-body text-center">
    <h5>No Term found.</h5>
    <p>You need to add a term before applying marking scheme to a course.</p>
    <a href="{{route('terms.index')}}" class="btn btn-primary waves-effect waves-light" data-action="{{route('terms.index')}}">
      <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Term") }}
    </a>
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
<script>
  var page = "Courses",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",

    ajaxUrlMstCourse = "{!! $dt_ajax_urlMstcourse !!}",
    ajaxUrlMstCourse2 = "{!! $dt_ajax_url_mstCourse_new !!}",

    tab_name = "{!! $active !!}",
    type = "{!! $active !!}"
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