@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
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
<style type="text/css">
  .setting-cover-image {
    width: 96%;
    margin-left: 15px;
}
.copo-dd .select2-container {
        min-width: 150px !important;
  }
.avatar_size {
      height:20px;
      width:22px;
  }
.table-responsive {
    overflow-x: hidden !important;

}
</style>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{$row->title}} ({{$row->course_code}})</h5>
    </div>
  </div>
</div>

<div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{route('teacher.course.content',$row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/contents') }}" role="tab">
          Course Content
        </a>
      </li>
      </li>
      @if(permissionCheck(['teacher_course_discussion','All Permission']))
        <li class="nav-item">
          <a href="{{route('teacher.course.discussions',$row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/discussions') }}" role="tab">
            Discussions
          </a>
        </li>
      @endif
      <li class="nav-item">
        <a href="{{route('teacher.course.student',$row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/students') }} {{Nav::isResource('teacher/course-mgt/student-progress')}}" role="tab">
          Students
        </a>
      </li>
      @if(permissionCheck(['teacher_course_lesson_plan','All Permission'])) 
      <li class="nav-item">
          <a href="{{route('teacher.course.lesson_plan', $row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/lesson-plan') }}" role="tab">
              Lesson Plan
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
      @if(permissionCheck(['course_co_po_view','All Permission']))
        <li class="nav-item">
          <a href="{{route('teacher.course.copo',$row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/co_po') }}" role="tab">
            {{__('adminstaticword.copo')}}
          </a>
        </li>
      @endif

      @if(permissionCheck(['teacher_course_projects','All Permission']))
       <li class="nav-item">
          <a href="{{route('teacher.course.projects',$row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/projects') }}" role="tab">
            Projects
          </a>
        </li>
      @endif

        
      <li class="nav-item">
        <a href="{{route('teacher.course.announcement',$row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/announcement') }}" role="tab">
          {{__('adminstaticword.Announcements')}}
        </a>
      </li>

      
      @if(permissionCheck(['marking_scheme_assign_course','All Permission']))
        <li class="nav-item">
          <a href="{{route('teacher.course.evaluation_marking',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/evaluation_marking_scheme') }}" role="tab">
            Marking Scheme
          </a>
        </li>
      @endif

      @if(permissionCheck(['gradebook_list','All Permission']))
        <li class="nav-item">
          <a href="{{route('teacher.gradebook.index',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/gradebook') }}" role="tab">
          {{__('adminstaticword.Gradebook')}}
          </a>
        </li>
      @endif

      

      <li class="nav-item">
        <a href="{{route('teacher.course.page',$row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/pages') }}" role="tab">
          {{__('adminstaticword.Pages')}}
        </a>
      </li>
      <li class="nav-item">
        <a href="{{route('teacher.settings_course_import_export',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/settings') }}" role="tab">
          {{__('adminstaticword.Settings')}}
        </a>
      </li>

      {{--
      <li class="nav-item">
        <a href="{{route('teacher.course.edit',$row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/settings') }}" role="tab">
          {{__('adminstaticword.Settings')}}
        </a>
      </li>
      <li class="nav-item">
        <a href="{{route('teacher.course.section',$row->id)}}" class="nav-link {{ Nav::isResource('teacher/course-mgt/sections') }}" role="tab">
          {{__('adminstaticword.Sections')}}
        </a>
      </li>
       !--}}

       <li class="nav-item">
        <a href="{{route('teacher.course.quizzes',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/quizzes') }}" role="tab">
          {{__('adminstaticword.Quizzes')}}
        </a>
      </li>

       <li class="nav-item">
        <a href="{{route('teacher.course.assignment',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/assignment') }}" role="tab">
          {{__('adminstaticword.Assignment')}}
        </a>
      </li>


    </ul>
  </div>
</div>

{!!$tab_content!!}

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/course_discussions.js")}}'></script>
<script>
  var routegetRubricRowTemplate = "{{route('teacher.course.getRubricRowTemplate',$row->id)}}";
var ajaxPageUrl = "{{route('teacher.course.page',$row->id)}}";
var ajaxAnnouncementUrl = "{{route('teacher.course.announcement',$row->id)}}";
var ajaxUpdateStatusUrl = "{{route('teacher.course.change_status')}}";
var ajaxCreateSectionUrl = "{{route('teacher.course.create_section',$row->id)}}";

var ajaxQuizsUrl = "{{route('teacher.course.quizzes',$row->id)}}";
var ajaxAssigmnentUrl = "{{route('teacher.course.assignment',$row->id)}}";
//course discussions
  var likeRoute = "{{ route('teacher.course.like') }}";
  var followRoute = "{{ route('teacher.course.follow') }}";
  var indexRoute = "{{ route('teacher.discussion_forum.index') }}";
  var deleteRoute = "{{ route('teacher.course.delete') }}";
  var replyRoute = "{{ route('teacher.course.replyComment') }}";
  var likeComment = "{{ route('teacher.discussion_forum.likeComment') }}";
  var emojiCSS = "{{ asset('vendor/emojionearea/emojionearea.css') }}";
  var emojiJS = "{{ asset('theme/assets/page/emojionearea/emojionearea.js') }}";
  var AWS_PATH_SHOW = "{{ AWS_PATH_SHOW }}/profile_img/";


var sectionRow = {!!isset($course_users) ? count($course_users) : 0!!};
$(document).on('click', '.img-upload', function() {
  var title = $(this).data('title'),
      //type = $(this).data('type'),
      //parent_course_structure_id = $(this).data('parent-structure'),
      course_id = $(this).data('course-id'),
      //course_structure_id = $(this).data('course-structure'),
      ajaxFormUrl = $(this).data('url');
      //globalTemplateId = $(this).data('parent-template-id');
     // globalStructId = $(this).data('parent-structure');
      //alert(ajaxFormUrl);
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: ajaxFormUrl,
    data: {course_id:course_id},
    dataType : "json",
    beforeSend:function(){ 
      $('.modal[data-id="commonModal"] .modal-title').html(title);
      $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
      $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
      $('.modal[data-id="commonModal"]').modal('show');
    },
    success:function(data){
      if(data.error) {
        toastr.error(data.error);
        $('.modal[data-id="commonModal"]').modal('hide');
      } else {
        console.log(data);
        
        $('.modal[data-id="commonModal"] form').attr('action',data.action)
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
        $('.modal[data-id="commonModal"] .modal-body').html(data.html);
        $('.modal[data-id="commonModal"]').modal('show');
        // if(data.type=='all') {
        //   $('.modal[data-id="commonModal"] .modal-footer').addClass('d-none');
        // }
        // else { 
        //   $('.modal[data-id="commonModal"] .modal-footer').removeClass('d-none');
        // }
      //  $('input[name="course_structure_id"]').val(course_structure_id);
      //  $('input[name="parent_course_structure_id"]').val(parent_course_structure_id);
      //  $('input[name="course_template_id"]').val(course_template_id);
       // if($('#detail').length>0) initCkeditor('detail')
       // loadPlayer();
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
})
</script>
<script src='{{asset(theme."assets/page/teacher/".$custom_js."?v=".time())}}'></script>
<script type="text/javascript">
var studentViewUrl = "{{route('teacher_student_view.course.content',$row->id)}}";
$(document).on('click', '.student_view', function() {
  var section_id = $("#section_id").val();
  if(typeof section_id !== 'undefined' && section_id !== "")
  {
    var newurl = studentViewUrl + '/' + section_id;
    window.location.href = newurl;
  }
  else
  {
    var newurl = studentViewUrl;
    window.location.href = newurl;
  }
});
</script>
<script type="text/javascript">
  // $(document).ready(function() {
  //   var ajaxFormUrl = "{{route('teacher.course.getCoOnLoad')}}";
  //   var id = "{{$row->id}}";
  //     $.ajax({
  //       headers: {
  //       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //       },
  //       type:"get",
  //       url: ajaxFormUrl,
  //       dataType : "json",
  //       data: {id:id},
  //       beforeSend:function(){
  //       },
  //       success:function(data){
  //         if(data.error) {
  //           toastr.error(data.error);
  //         } else {
  //           $('.newpo_wrapper').html(data.html);
  //         }

  //       },
  //       error: function(XMLHttpRequest, textStatus, errorThrown) {
  //         toastr.error("Something went wrong! Please try again");
  //       }
  //     });   
  // });
</script>
@endsection
