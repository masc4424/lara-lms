@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Courses'))
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Account Management</a>
</li>
<li class="breadcrumb-item">
  <a href={{route('department.index')}}>Department</a>
</li>
<li class="breadcrumb-item">
  <a href={{route('universityprogram.index')}}>{{__('adminstaticword.university_program')}}</a>
</li>
@endsection
@section('body')

@if(Session::has('success') || Session::has('error'))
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
	@else
    <div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
    <span class="alert-icon alert-icon-lg text-danger me-2">

    <i class="fa-solid fa-xmark"></i>
    </span>
    <div class="d-flex flex-column ps-1">
        <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
        @if(Session::has('error_details'))
        <p class="mb-0 text-black-50">
        {{Session::get('error_details')}}
        </p>
        @php Session::forget('error_details'); @endphp
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
</div>
@php Session::forget('success');  Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">
        {{__('adminstaticword.Course')}}  {{__('adminstaticword.list')}}
      </h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">     
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    @if(!empty($course_list))
    <div class="demo-inline-spacing mt-3">
      <div class="form-check form-check-primary mt-1">
        <input class="form-check-input all_check"  type="checkbox" id="all_check">
        <label class="form-check-label" for="all_check"> Check All </label>
      </div>
      <form method="post" id="validation-form" name="Frm" action="{{route('universityprogram.assignCourseToProgram')}}" onsubmit="validateDropdownsBeforeSubmit(event)">
        {{ csrf_field() }}
        <input type="hidden" name="university_program_id" id="university_program_id" value="{{$program_id}}">
        <div class="list-group" id="courseCheck">
          @foreach($course_list as $course)
          <div class="list-group-item list-group-item-action d-flex align-items-center cursor-pointer">
            <div class="w-100">
              <div class="d-flex justify-content-between">
                <div class="form-check form-check-primary mt-1">
                  <input class="form-check-input checkbox"  type="checkbox" value="{{$course->mst_courses_id}}" name="mst_courses_id[]" id="customCheckPrimary{{$course->mst_courses_id}}" data-coursetitle="{{$course->course_name}}">
                  <label class="form-check-label" for="customCheckPrimary{{$course->mst_courses_id}}"> {{$course->course_name}} </label>
                </div>
                <div class="add-btn w-25">
                  <select id="program_id_{{$course->mst_courses_id}}" name="program_id[{{$course->mst_courses_id}}]" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}">
                    <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}</option>
                    @foreach($programList as $key=>$value)
                      <option value="{{$value->program_id}}">{{$value->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        <button type="submit" id="submitbutton" class="btn btn-primary mt-2">Assign</button>
      </form>
    </div>
    @else
    <p class="card-text text-center">No new course found</p>
    @endif
  </div>
</div>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/assign_course_program.js?v=".time())}}'></script>
@endsection