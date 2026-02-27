@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('student.course.index')}}">{{__('adminstaticword.Course')}}</a>
</li>
@endsection
@section('title', $title)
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

<style>
    .avatar_size {
        height:20px;
        width:22px;
    }
</style>


@php
    $now = \Carbon\Carbon::now()->timezone(config('app.timezone'));
    $startTime = isset($course_start_time) ? \Carbon\Carbon::parse($course_start_time) : null;
@endphp

@if($startTime && $now->gte($startTime))
    @if(isset($show_exit_survey) && $show_exit_survey)
        <a href="{{ route('student.course.survey_exam', $row->id) }}" 
          class="btn btn-primary mb-3 w-100 text-start d-flex justify-content-between align-items-center"
          data-start_time="{{ \Carbon\Carbon::parse($row->start_time)->timezone(config('app.timezone'))->format('Y-m-d H:i:s') }}"
          data-end_time="{{ \Carbon\Carbon::parse($row->end_time)->timezone(config('app.timezone'))->format('Y-m-d H:i:s') }}"
          id="survey-link-{{ $row->id }}">
          <div>
              Course Exit Survey &bull;
              <small class="countdown-text"></small>
          </div>
          <small class="bg-white border p-1 rounded-circle text-secondary">
              <i class="ti ti-chevron-right"></i>
          </small>
        </a>
    @endif
@endif


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
     {{-- <h5 class="card-header">{{$row->title}} ({{$row->course_code}})</h5> --}}
     <h5 class="card-header">{{$row->title}}</h5>
    </div>
  </div>
</div>

@if(!empty($certificate))
  <div class="d-flex justify-content-between bg-label-success p-3 mb-2 rounded">
    <p class="my-2 text-center">Your Certificate for this course has been generated.</p>
    <a href="{{ route('student.certificate.view', $certificate->ind_student_certification_id) }}" class="btn btn-outline-success">View</a>
  </div>
@endif

<div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{route('student.course.content',$row->id)}}" class="nav-link {{ Nav::isResource('student/course/contents') }}" role="tab">
          {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Content') }}
        </a>
      </li>
      @if(permissionCheck(['student_course_discussion','All Permission']))
        <li class="nav-item">
          <a href="{{route('student.course.discussions',$row->id)}}" class="nav-link {{ Nav::isResource('student/course/discussions') }}" role="tab">
            Discussions
          </a>
        </li>
      @endif
      @if(permissionCheck(['student_view_progress','All Permission']))
      <li class="nav-item">
        <a href="{{route('student.course.progress',$row->id)}}" class="nav-link {{ Nav::isResource('student/course/progress') }}" role="tab">
          {{ __('adminstaticword.Progress') }}
        </a>
      </li>
      @endif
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
      @if(permissionCheck(['student_view_projects','All Permission']))
      <li class="nav-item">
        <a href="{{route('student.course.projects',$row->id)}}" class="nav-link {{ Nav::isResource('student/course/projects') }}" role="tab">
          Projects
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_course_announcement','All Permission']))
      <li class="nav-item">
        <a href="{{route('student.course.announcement',$row->id)}}" class="nav-link {{ Nav::isResource('student/course/announcement') }}" role="tab">
          {{__('adminstaticword.Announcements')}}
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_course_pages','All Permission']))
      <li class="nav-item">
        <a href="{{route('student.course.page',$row->id)}}" class="nav-link {{ Nav::isResource('student/course/pages') }}" role="tab">
          {{__('adminstaticword.Pages')}}
        </a>
      </li>
      @endif
      @if(permissionCheck(['course_co_po_view','All Permission']))
      <li class="nav-item">
        <a href="{{route('student.course.outcomes',$row->id)}}" class="nav-link {{ Nav::isResource('student/course/outcomes') }}" role="tab">
          {{__('adminstaticword.Outcomes')}}
        </a>
      </li>
     @endif
      @if(permissionCheck(['student_course_quizzes','All Permission']))
        <li class="nav-item">
          @if($course_completion_percentage >= 100)
            <a href="{{route('student.course.quizzes',$row->id)}}" class="nav-link {{ Nav::isResource('student/course/quizzes') }}" role="tab">
              {{__('adminstaticword.Quizzes')}}
            </a>
          @else
            <a href="javascript:void(0);" class="nav-link disabled" role="tab"
              data-bs-toggle="tooltip" data-bs-placement="top" 
              title="Complete 100% of course content to unlock Quizzes">
              {{__('adminstaticword.Quizzes')}} <i class="ti ti-lock ti-xs ms-1"></i>
            </a>
          @endif
        </li>
        @endif
      @if(permissionCheck(['student_course_assignment','All Permission']))
       <li class="nav-item">
        <a href="{{route('student.course.assignment',$row->id)}}" class="nav-link {{ Nav::isResource('student/course/assignment') }}" role="tab">
          {{__('adminstaticword.Assignment')}}
        </a>
      </li>
      @endif

      {{-- @if(permissionCheck(['course_certificate_view','All Permission'])) --}}
        @if(permissionCheck(['student_course_certificate','All Permission']))
        <li class="nav-item">
          @if($course_completion_percentage >= 100)
            <a href="{{route('student.course_certificate.certificate',$row->id)}}"
              class="nav-link {{ Nav::isResource('student/course_certificate/certificate') }}"
              role="tab">
              Completion Certificate
            </a>
          @else
            <a href="javascript:void(0);" class="nav-link disabled" role="tab"
              data-bs-toggle="tooltip" data-bs-placement="top"
              title="Complete 100% of course content to unlock Completion Certificate">
              Completion Certificate <i class="ti ti-lock ti-xs ms-1"></i>
            </a>
          @endif
        </li>
        @endif
      {{-- @endif --}}
    </ul>
  </div>
</div>

{!!$tab_content!!}

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/student/course_discussions.js")}}'></script>

<script>
var ajaxPageUrl = "{{route('student.course.page',$row->id)}}";
var ajaxAnnouncementUrl = "{{route('student.course.announcement',$row->id)}}";
var ajaxUpdateStatusUrl = "{{route('course.change_status')}}";
var ajaxCreateSectionUrl = "{{route('course.create_section',$row->id)}}";

var ajaxQuizsUrl = "{{route('student.course.quizzes',$row->id)}}";
var ajaxAssigmnentUrl = "{{route('student.course.assignment',$row->id)}}";
//course discussions
var likeRoute = "{{ route('student.course.like') }}";
var followRoute = "{{ route('student.course.follow') }}";
var indexRoute = "{{ route('student.discussion_forum.index') }}";
var deleteRoute = "{{ route('student.course.delete') }}";
var replyRoute = "{{ route('student.course.replyComment') }}";
var likeComment = "{{ route('student.discussion_forum.likeComment') }}";
var emojiCSS = "{{ asset('vendor/emojionearea/emojionearea.css') }}";
var emojiJS = "{{ asset('theme/assets/page/emojionearea/emojionearea.js') }}";
var AWS_PATH_SHOW = "{{ AWS_PATH_SHOW }}/profile_img/";


var sectionRow = {!!isset($course_users) ? count($course_users) : 0!!};
</script>
<script src='{{asset(theme."assets/page/student/".$custom_js."?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/student/exit_survey_reverse_countdown.js")}}'></script>
@endsection