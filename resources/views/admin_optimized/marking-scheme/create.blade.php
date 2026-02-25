@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.MarkingScheme')}}</a>
</li>
@endsection
@if(isset($id) && $id != '')
@section('title', __('adminstaticword.EditMarkingScheme'))
@else
@section('title', __('adminstaticword.NewMarkingScheme'))
@endif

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
  <div class="col-12">
    <div class="d-flex justify-content-start gap-2">
      
      <a href="{{route('grading-certificate.marking-scheme')}}" class="waves-effect waves-light text-muted" data-action="{{route('grading-certificate.marking-scheme')}}">
        <i class="fa-solid fa-arrow-left mt-2"></i>
      </a>
      <h4>{{__('adminstaticword.MarkingScheme')}}</h4>
      <div class="col-md-2">
        
      </div>
    </div>
  </div>
</div>
<form id="validation-form" method="POST" action="{{route('grading-certificate.marking-scheme.create')}}" enctype="multipart/form-data">
  {{csrf_field()}}
  <input type="hidden" name="gc_marking_scheme_header_id" value="{{ isset($id) && $id != '' ? $id : ''}}">
  {{-- <div class="card">
    <div class="card-body my-xl-n3">
      <div class="row">
        <div class="mb-3">
          <div class="form-group">
            <div class="align-items-center d-flex justify-content-between">
              <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
            </div>
            <input type="text" id="name" name="name" class="form-control w-25" placeholder="Enter a title" value="{{ isset($markingSchemeHeader->name) && $markingSchemeHeader->name != '' ? $markingSchemeHeader->name : ''}}" required>
            <div class="float-end my-xl-n4">
              <p class="mb-0 weightage"></p>
              <p class="btn btn-label-danger btn-sm weightage_per"> 0% allotted</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> !--}}

  <div class="card">
    <div class="card-body my-xl-n3">
      <div class="row align-items-center">
        <div class="col-md-3 mb-3">
          <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Enter a title" value="{{ isset($markingSchemeHeader->name) && $markingSchemeHeader->name != '' ? $markingSchemeHeader->name : ''}}" required>
        </div>

        <div class="col-md-3 mb-3">
          <label for="course_category_id" class="form-label">{{ __('adminstaticword.Integrated') }} {{ __('adminstaticword.with') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}</label>
          <select id="course_category_id" name="course_category_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}">
            <option value="">{{ __('adminstaticword.Select') }} a {{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}</option>
            @foreach($course_category_list as $course_category)
              <option value="{{$course_category->course_category_id}}" {{ (isset($markingSchemeHeader) && $markingSchemeHeader->course_category_id == $course_category->course_category_id) ? 'selected' : '' }}>{{$course_category->name}}</option>
            @endforeach
          </select>
        </div>

        @if($show_top_concept)
          <div class="col-md-3 mb-3">
            <label for="" class="form-label">Top Concept</label>
            <div class="form-group mb-3" id="top_concept_container">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="is_rcc_top_concept" id="inlineRadio3" value="y"
                  {{ isset($markingSchemeHeader) && $markingSchemeHeader->is_rcc_top_concept == 'y' ? 'checked' : '' }}>
                <label class="form-check-label" for="inlineRadio3">{{ __('adminstaticword.Yes') }}</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="is_rcc_top_concept" id="inlineRadio4" value="n"
                  {{ !isset($markingSchemeHeader) || $markingSchemeHeader->is_rcc_top_concept == 'n' ? 'checked' : '' }}>
                <label class="form-check-label" for="inlineRadio4">{{ __('adminstaticword.No') }}</label>
              </div>
            </div>
          </div>
        @else
          <div class="col-md-3 mb-3"></div>
        @endif
        
        <div class="col-md-3 text-end">
          <p class="mb-0 weightage"></p>
          @if(isset($show_percentage) && $show_percentage === 'with_percentage_value')
            <p class="btn btn-label-danger btn-sm weightage_per">0% allotted</p>
          @else
            <p class="btn btn-label-danger btn-sm weightage_per">0 allotted</p>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
    <h5 class="mt-3 my-2">ASSESSMENTS</h5>
    <div class="create-button2">
      <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Add") }}
        </button>
        <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
          <li><a class="dropdown-item" href="javascript:void(0);" data-action="exam">{{ __('Exam') }}</a></li>
          <li><a class="dropdown-item" href="javascript:void(0);" data-action="quizzes">{{ __('Quizzes') }}</a></li>
          <li><a class="dropdown-item" href="javascript:void(0);" data-action="assignments">{{ __('Assignments') }}</a></li>
          <li><a class="dropdown-item" href="javascript:void(0);" data-action="custom">{{ __('Custom') }}</a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="d-flex">
  <p class="">Basic Settings</p>
  </div>

  <input type="hidden" name="cards" id="cardsData">
  
  <div id="cardContainer">
    <!-- Edit information -->
    @if(isset($markingScheme) && !empty($markingScheme))
    @foreach($markingScheme as $scheme)

     @switch($scheme->nevigate_type)
        @case('e')
            @php $card_name = "exam"; @endphp
            @break
        @case('q')
        @php $card_name = "quiz"; @endphp
            @break
        @case('a')
            @php $card_name = "assignment"; @endphp
            @break
        @case('c')
        @php $card_name = "custom"; @endphp
            
    @endswitch


    <div class="card mb-3" id="{{ $card_name }}Card">
      <div class="card-body">
        <div class="align-items-center d-flex justify-content-between">
          <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">
            @switch($scheme->nevigate_type)
                @case('e')
                    {{ __('Exam') }}
                    @break
                @case('q')
                    {{ __('Quiz') }}
                    @break
                @case('a')
                    {{ __('Assignment') }}
                    @break
                @case('c')
                    {{ __('Custom') }}
                    
            @endswitch
          </button>

          <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
        </div>
        <div class="d-flex text-muted">
          <i class="ti ti-info-circle mx-1"></i>
          @if(in_array($scheme->nevigate_type, ['e', 'q', 'a']))
              <p>
                  The provided weightage will be calculated on the cumulative score of 
                  @switch($scheme->nevigate_type)
                      @case('e')
                          exams
                          @break
                      @case('q')
                          quizzes
                          @break
                      @case('a')
                          assignments
                          @break
                  @endswitch
                  secured by the student.
              </p>
          @elseif($scheme->nevigate_type === 'c')
              <p>The provided weightage will be calculated on the score secured by the student.</p>
          @endif
        </div>
        <div class="row">
          @if($scheme->nevigate_type === 'e')
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="examination_name_id" class="form-label">{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
                    <select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}" required>
                        <option value="">Select</option>
                        @foreach($exam_name as $name)
                            <option value="{{ $name->examination_name_id }}" {{ $scheme->examination_name_id == $name->examination_name_id ? 'selected' : '' }}>{{ $name->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @elseif($scheme->nevigate_type === 'c')
            <div class="col-md-4 mb-3">
              {{-- <div class="form-group">
                <label for="custom_name" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" id="custom_name" name="custom_name" class="form-control" placeholder="Enter a title" value="{{ $scheme->custom_name }}" required>
              </div> !--}}
              <label for="category_calender_activity_id" class="form-label">{{ __('adminstaticword.Custom') }} {{ __('adminstaticword.Name') }}</label>
              <select id="category_calender_activity_id" name="category_calender_activity_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Custom') }} {{ __('adminstaticword.Name') }}">
                <option value="">{{ __('adminstaticword.Select') }} a {{ __('adminstaticword.Custom') }} {{ __('adminstaticword.Name') }}</option>
                @foreach($internal_activity_list as $value)
                  <option value="{{ $value->category_calender_activity_id }}" 
                    {{ $scheme->category_calender_activity_id == $value->category_calender_activity_id ? 'selected' : '' }}>
                    {{ $value->name }}
                  </option>
                @endforeach
              </select>
            </div>
          @endif
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label for="weightage" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
              <input type="number" id="weightage" name="weightage[{{ $scheme->tran_gc_marking_scheme_id }}]" class="form-control weightage_number" placeholder="Enter weightage value" value="{{ intval($scheme->weightage) }}" required min="1" max="100" maxlength="3">
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    <!-- Edit Edit information -->
    @else
    <!-- Create information -->
    <!-- Exam Card -->
    <div class="card mb-3" id="examCard">
      <div class="card-body">
        <div class="align-items-center d-flex justify-content-between">
          <span class="badge bg-info mb-2 m-1">Exams</span>
          <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
        </div>
        <div class="d-flex text-muted">
          <i class="ti ti-info-circle mx-1"></i>
          <p>The provided weightage will be calculated on the cumulative score of exams secured by the student.</p>
        </div>
        <div class="row">
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label for="examination_name_id" class="form-label">{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
              <select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}" required>
                <option value="">Select</option>
                @foreach($exam_name as $name)
                <option value="{{$name->examination_name_id }}">{{$name->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label for="weightage" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
              <input type="number" id="weightage" name="weightage" class="form-control weightage_number" placeholder="Enter weightage value" value="" required min="1" max="100" maxlength="3">
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Quizzes Card -->
    <div class="card mb-3" id="quizCard">
      <div class="card-body">
        <div class="align-items-center d-flex justify-content-between">
          <span class="badge bg-info mb-2 m-1">Quizzes</span>
          <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
        </div>
        <div class="d-flex text-muted">
          <i class="ti ti-info-circle mx-1"></i>
          <p>The provided weightage will be calculated on the cumulative score of quizzes secured by the student.</p>
        </div>
        <div class="row">
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label for="weightage" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
              <input type="number" id="weightage" name="q_weightage" class="form-control weightage_number" placeholder="Enter weightage value" value="" required min="1" max="100" maxlength="3">
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Assignments Card -->
    <div class="card mb-3" id="assignmentCard">
      <div class="card-body">
        <div class="align-items-center d-flex justify-content-between">
          <span class="badge bg-info mb-2 m-1">Assignments</span>
          <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
        </div>
        <div class="d-flex text-muted">
          <i class="ti ti-info-circle mx-1"></i>
          <p>The provided weightage will be calculated on the cumulative score of assignments secured by the student.</p>
        </div>
        <div class="row">
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label for="weightage" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
              <input type="number" id="weightage" name="a_weightage" class="form-control weightage_number" placeholder="Enter weightage value" value="" required min="1" max="100" maxlength="3">
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End Create information -->
    @endif

  </div>
  <div class="row float-end">
    <div class="col-md-12">
      <a href="{{route('grading-certificate.marking-scheme')}}" class="btn btn-label-danger mx-1">Cancel</a>      
      <button type="submit" value="submit" class="btn btn-primary" id="create-button">Save</button>
    </div>
  </div>
</form>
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
  const examData = @json($exam_name);
  const customData = @json($internal_activity_list);
  const create_url = "{{route('grading-certificate.marking-scheme')}}";
  var show_percentage = "{{ $show_percentage }}";
</script>
<script src='{{asset(theme."assets/page/marking-scheme.js?v=".RELEASE_VERSION)}}'></script>
@endsection