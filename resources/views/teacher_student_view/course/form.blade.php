@extends(teacher_student_view.'/layouts.master')
@section('title', $title)
@section('parent_url', $parent_page_url)
@section('parent_title', __('adminstaticword.Student'). ' ' .__('adminstaticword.Course'). ' ' .__('adminstaticword.View'))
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-start flex-md-row align-items-lg-center flex-column gap-2 mb-3">
      <a href="{{route('course.content', $row->id)}}"><i class="ti ti-arrow-left text-muted"></i></a>
      <h5 class="card-header">{{$row->title}}</h5>
    </div>
  </div>
</div>

<div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{route('teacher_student_view.course.content',$row->id)}}" class="nav-link {{ Nav::isResource('teacher_student_view/course/contents') }}" role="tab">
          Course Content
        </a>
      </li>
      </li>
      <!-- <li class="nav-item">
        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-examination" aria-controls="navs-justified-home" aria-selected="true">
          Examinations
        </button>
      </li>
      <li class="nav-item">
        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-quiz" aria-controls="navs-justified-home" aria-selected="true">
          Quizzes & Assignments
        </button>
      </li> -->
      <li class="nav-item">
        <a href="{{route('teacher_student_view.course.announcement',$row->id)}}" class="nav-link {{ Nav::isResource('teacher_student_view/course/announcement') }} disabled" role="tab">
          {{__('adminstaticword.Announcements')}}
        </a>
      </li>
      <li class="nav-item">
        <a href="{{route('teacher_student_view.course.page',$row->id)}}" class="nav-link {{ Nav::isResource('teacher_student_view/course/pages') }} disabled" role="tab">
          {{__('adminstaticword.Pages')}}
        </a>
      </li>
    </ul>
  </div>
</div>

{!!$tab_content!!}

@endsection

@section('scripts')
<script>
var ajaxPageUrl = "{{route('teacher_student_view.course.page',$row->id)}}";
var ajaxAnnouncementUrl = "{{route('teacher_student_view.course.announcement',$row->id)}}";
var ajaxUpdateStatusUrl = "{{route('course.change_status')}}";
var ajaxCreateSectionUrl = "{{route('course.create_section',$row->id)}}";
var sectionRow = {!!isset($course_users) ? count($course_users) : 0!!};
</script>
<script src='{{asset(theme."assets/page/teacher_student_view/".$custom_js."?v=".time())}}'></script>
@endsection