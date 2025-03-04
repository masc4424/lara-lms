@extends(view_teacher.'/layouts.master')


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
<div class="d-flex mb-3">
  <span>
    <a href="{{ route('teacher.lesson_plan.index') }}" class="text-dark d-flex align-items-center">
      <i class="ti ti-arrow-left me-2"></i>
    </a>
  </span>
  <span>
    <small class="mb-3">CHOOSE A COURSE FOR CREATING LESSON PLANS</small>
  </span>
</div>




<div class="card p-4">
  <div class="mb-3">
    <label for="course" class="form-label">Course<span class="text-danger">*</span></label>
    <select id="course" class="form-select select2">
      <option selected>Select</option>
      <option value="1">Course 1</option>
      <option value="2">Course 2</option>
    </select>
  </div>
  <div class="d-flex justify-content-end">
   
    <a href="{{ route('teacher.lesson_plan.index') }}" class="btn bg-label-danger me-2">
      Cancel
    </a>
    <a href="{{route('teacher.lesson_plan.lesson_plan_index')}}" class="btn btn-primary">
     Next
    </a>
  </div>
</div>


@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/course_selection.js")}}'></script>
@endsection
