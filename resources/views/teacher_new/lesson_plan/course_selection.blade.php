@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.LessonPlan')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.New'))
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
    <i class="ti ti-alert-circle ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-0">{{Session::get('error')}}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@endif
<div class="d-flex mb-2">
  <span>
    <a href="{{ route('teacher.lesson_plan.index') }}" class="text-dark d-flex align-items-center">
      <i class="ti ti-arrow-left me-2"></i>
    </a>
  </span>
</div>
<span>
  <small>CHOOSE A COURSE FOR CREATING LESSON PLANS</small>
</span>
<form id="validation-form" method="POST" action="{{ route('teacher.lesson_plan.course_selection') }}">
  @csrf
  <div class="card p-4 mt-2">
    <div class="row">
      <div class="mb-3 col-md-4">
        <label class="form-label" for="university_program_id">{{__('adminstaticword.Program')}} <span class="text-danger">*</span></label>
        <select id="university_program_id" data-id="university_program_id" name="university_program_id" class="form-select filter_multi select2" data-allow-clear="true" data-next-id="program_id" data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}">
          <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}</option>
          @foreach($university_programs as $program)
          <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
          @endforeach
        </select>
      </div>

      <div class="mb-3 col-md-4">
        <label for="program_id" class="form-label">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
        <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Semester" data-next-url="{{route('ajax.getMstCourseByProgram')}}" data-next-id="mst_courses_id">
          <option value="">{{__('adminstaticword.Select')}} {{ __('adminstaticword.Semester') }}</option>
        </select>
      </div>

      <div class="mb-3 col-md-4">
        <label for="mst_courses_id" class="form-label">{{__('adminstaticword.Course')}} <span class="text-danger">*</span></label>
        <select id="mst_courses_id" name="mst_courses_id" class="form-select select2" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}">
          <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}</option>
          {{-- @foreach($course_list as $course)
            <option value="{{$course->mst_courses_id}}">{{$course->course_name}} ({{$course->course_code}})</option>
          @endforeach --}}
        </select>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end mt-3">
    <a href="{{ route('teacher.lesson_plan.index') }}" class="btn bg-label-danger me-2">Cancel</a>
    @if(permissionCheck(['lesson_plan_view_plan','All Permission'])) 
      <button type="submit" class="btn btn-primary">Next</button>
    @endif
  </div>
</form>

@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/course_selection.js")}}'></script>
@endsection
