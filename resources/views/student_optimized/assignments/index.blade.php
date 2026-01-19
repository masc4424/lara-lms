@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.Assignments'))
@section('stylesheets')
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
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
      <h5 class="card-header">{{__('adminstaticword.Assignment')}}</h5>
      <div class="col-md-6"></div>
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          
          {{-- <form class="row g-2" method="get" action="#" enctype="multipart/form-data"> --}}

          <div class="row g-2">
            <div class="col-md-3 mb-3">
              <div class="form-group">
                <select id="university_program_id" 
                        name="university_program_id" 
                        class="form-select select2 filter_multi" 
                        data-next-id="program_id" 
                        data-next-url="{{route('student.course.get_semester_by_program')}}" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}</option>
                  @foreach ($university_program as $program)
                    <option value="{{ $program->university_program_id }}" 
                      {{ count($university_program) === 1 ? 'selected' : '' }}>
                      {{ $program->name }} ({{ $program->code }})
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
            
            

            <div class="col-md-3 mb-3">
              <div class="form-group">
                <select id="program_id" name="program_id" class="form-select select2 filter_multi"  data-next-id="course_id" data-next-url="{{route('student.course.get_course_by_semester')}}" data-success-next-id="exam_id"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}</option>
                </select>
              </div>
            </div>

            <div class="col-md-3 mb-3">
              <div class="form-group">
                <select id="course_id" name="course_id" class="form-select select2 filter_multi" data-placeholder="{{__('adminstaticword.Select')}}  {{__('adminstaticword.Course')}}">
                  <option value="">{{__('adminstaticword.Select')}}  {{__('adminstaticword.Course')}}</option>
                </select>
              </div>
            </div>

            {{--
            <div class="col-md-2 mb-3">
              <div class="form-group">
                <select id="exam_id" name="exam_id" class="form-select select2" data-placeholder="{{ __('adminstaticword.Exam') }}">
                  <option value="">{{ __('adminstaticword.Exam') }}</option>
                  @if(isset($exams) && count($exams) > 0)
                  @foreach($exams as $key => $val)
                  <option value="{{$key}}">{{$val}}</option>
                  @endforeach
                  @endif
                </select>
              </div>
            </div>
            !--}}

            <!-- <div class="col-md-2 mb-3">
              <div class="form-group">
                <select id="exam_type" name="exam_type" class="form-select select2 filter_multi" data-placeholder="{{ __('adminstaticword.category') }}">
                  {{--<option value="">Category</option>!--}}
                  <option value="e">{{ __('adminstaticword.Examination') }}</option>
                  <option value="q">{{ __('adminstaticword.Quiz') }}</option>
                  <option value="a">{{ __('adminstaticword.Assignment') }}</option>
                </select>
              </div>
            </div> -->

            <div class="col-md-3 mb-3">
              <div class="form-group">
                <select id="exam_status" name="exam_status" class="form-select select2 filter_multi" data-placeholder="{{ __('adminstaticword.Status') }}">
                  <option value="All {{ __('adminstaticword.Status') }}">All {{ __('adminstaticword.Status') }}</option>
                  <option value="completed">{{ __('adminstaticword.Completed') }}</option>
                  <option value="upcoming">{{ __('adminstaticword.Upcoming') }}</option>
                  <option value="expired">{{ __('adminstaticword.Not') }} {{ __('adminstaticword.Attempted') }}</option>
                  <option value="yet_to_start">{{ __('adminstaticword.Yettostart') }}</option>
                </select>
              </div>
            </div>
            
            
            <div class="justify-content-center mt-3 text-center">
              <a href="" class="btn btn-label-primary waves-effect">
                Reset
              </a>
              <button class="btn btn-primary waves-effect waves-light m-1" type="button" name="search" id="filter" >
                {{ __('adminstaticword.Search') }}
              </button>
            </div>
            {{-- </form> --}}
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- ====================== -->
<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('student.assignments')}}" data-page="{{__('adminstaticword.Assignment')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Assignment') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Schedule') }}</th>
          <th>{{ __('adminstaticword.Due') }} {{ __('adminstaticword.Date') }}</th>
          <th>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Marks') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
@endsection

@section('scripts')
  <script>
    $(document).ready(function() {
    // Check if a program is auto-selected and trigger change event
    var programSelect = $('#university_program_id');
    if (programSelect.val() && programSelect.val() !== '') {
      // Small delay to ensure DOM is fully loaded
      setTimeout(function() {
        programSelect.trigger('change');
      }, 100);
    }
  });
  </script>
  <script src='{{asset(theme."assets/page/student/assignments.js?v=".RELEASE_VERSION)}}'></script>
@endsection