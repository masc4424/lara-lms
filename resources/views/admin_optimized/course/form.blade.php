@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Curriculum</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('course.index')}}">Active Course</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/nouislider/nouislider.css")}}' />
  <style>
    .slider-labels {display: flex;justify-content: space-between;margin-top: 10px;}
    .slider-label {text-align: center;font-size: 11px;font-weight: bold;}
    .noUi-primary .noUi-base .noUi-origin .noUi-handle-lower {background: #dc3545 !important;}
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
  .setting-cover-image
  {
    width: 96%;
    margin-left: 15px;
  }
  .copo-dd .select2-container {
        min-width: 150px !important;
  }
</style>
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{$row->title}}</h5>
    </div>
  </div>
</div>
<div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        @if(permissionCheck(['active_course_view','All Permission']))
          <a href="{{route('course.content',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/contents') }}" role="tab">
            Course Content
          </a>
        @endif
      </li>
      </li>
      @if(permissionCheck(['course_student_view','All Permission']))
        <li class="nav-item">
            <a href="{{route('course.student',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/students') }}" role="tab">
              Students
            </a>
        </li>
      @endif
      @if(permissionCheck(['course_co_po_view','All Permission']))
      <li class="nav-item">
          <a href="{{route('course.copo',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/co_po') }}" role="tab">
            CO-PO
          </a>
      </li>
      @endif
      @if(permissionCheck(['admin_announcement_view','All Permission']))
        <li class="nav-item">
          <a href="{{route('course.announcement',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/announcement') }}" role="tab">
            {{__('adminstaticword.Announcements')}}
          </a>
        </li>
      @endif
      @if(permissionCheck(['course_page_view','All Permission']))
        <li class="nav-item">
          <a href="{{route('course.page',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/pages') }}" role="tab">
            {{__('adminstaticword.Pages')}}
          </a>
        </li>
      @endif

      <!-- <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle {{ Nav::isResource('course-mgt/marking_scheme',NULL,'show') }} {{ Nav::isResource('course-mgt/grading-scheme',NULL,'show') }}" data-bs-toggle="dropdown" href="#" role="button">Schemes</a>
        <ul class="dropdown-menu {{ Nav::isResource('course-mgt/marking_scheme',NULL) }} {{ Nav::isResource('course-mgt/grading-scheme',NULL) }}">
          <li><a class="dropdown-item {{ Nav::isResource('course-mgt/marking_scheme') }}" href="{{route('course.marking_scheme',$row->id)}}">Marking Scheme</a></li>
          <li><a class="dropdown-item {{ Nav::isResource('course-mgt/grading-scheme') }}" href="{{route('course.grading_scheme',$row->id)}}">{{__('adminstaticword.Grading_Scheme')}}</a></li>
        </ul>
      </li> -->

      <!-- <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle {{ Nav::isResource('course-mgt/marking_scheme', NULL, 'show') }} {{ Nav::isResource('course-mgt/grading-scheme', NULL, 'show') }}" data-bs-toggle="dropdown" href="#" role="button">{{ Nav::isResource('course-mgt/marking_scheme') ? 'Marking Scheme' : 'Grading Scheme' }}</a>
        <ul class="dropdown-menu {{ Nav::isResource('course-mgt/marking_scheme', NULL) }} {{ Nav::isResource('course-mgt/grading-scheme', NULL) }}">
          <li><a class="dropdown-item {{ Nav::isResource('course-mgt/marking_scheme') }}" href="{{ route('course.marking_scheme', $row->id) }}">Marking Scheme </a></li>
          <li><a class="dropdown-item {{ Nav::isResource('course-mgt/grading-scheme') }}" href="{{ route('course.grading_scheme', $row->id) }}">{{ __('adminstaticword.Grading_Scheme') }}</a></li>
        </ul>
      </li>
       -->

       <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle {{ Nav::isResource('course-mgt/marking_scheme',NULL,'show') }} {{ Nav::isResource('course-mgt/grading-scheme',NULL,'show') }}" data-bs-toggle="dropdown" href="#" role="button">
          {{ Nav::isResource('course-mgt/marking_scheme') ? 'Marking Scheme' : (Nav::isResource('course-mgt/grading-scheme') ? __('adminstaticword.Grading_Scheme') : 'Schemes') }}
        </a>
        <ul class="dropdown-menu {{ Nav::isResource('course-mgt/marking_scheme',NULL) }} {{ Nav::isResource('course-mgt/grading-scheme',NULL) }}">
          <li><a class="dropdown-item {{ Nav::isResource('course-mgt/marking_scheme') }}" href="{{route('course.marking_scheme',$row->id)}}">Marking Scheme</a></li>
          <li><a class="dropdown-item {{ Nav::isResource('course-mgt/grading-scheme') }}" href="{{route('course.grading_scheme',$row->id)}}">{{__('adminstaticword.Grading_Scheme')}}</a></li>
        </ul>
      </li>
      
      @if(permissionCheck(['active_course_update','All Permission'])) 
        <li class="nav-item">
          <a href="{{route('course.edit',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/settings') }}" role="tab">
            {{__('adminstaticword.Settings')}}
          </a>
        </li>
      @endif
      @if(permissionCheck(['course_section_view','All Permission']))
        <li class="nav-item">
          <a href="{{route('course.section',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/sections') }}" role="tab">
            {{__('adminstaticword.Sections')}}
          </a>        
        </li>
      @endif
      <li class="nav-item">
        <a href="{{route('course.quizzes',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/quizzes') }}" role="tab">
          {{__('adminstaticword.Quizzes')}}
        </a>
      </li>
      <li class="nav-item">
        <a href="{{route('course.assignment',$row->id)}}" class="nav-link {{ Nav::isResource('course-mgt/assignment') }}" role="tab">
          {{__('adminstaticword.Assignment')}}
        </a>
      </li>
    </ul>
  </div>
</div>
{!!$tab_content!!}
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sortablejs/sortable.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/nouislider/nouislider.js")}}'></script>
@endsection
@section('scripts')
<script>
  var routegetRubricRowTemplate = "{{route('teacher.course.getRubricRowTemplate',$row->id)}}";
var ajaxPageUrl = "{{route('course.page',$row->id)}}";
var ajaxAnnouncementUrl = "{{route('course.announcement',$row->id)}}";
var ajaxUpdateStatusUrl = "{{route('course.change_status')}}";
var ajaxCreateSectionUrl = "{{route('course.create_section',$row->id)}}";
var sectionRow = {!!isset($course_users) ? count($course_users) : 0!!};
var ajaxQuizsUrl = "{{route('course.quizzes',$row->id)}}";
var ajaxAssigmnentUrl = "{{route('course.assignment',$row->id)}}";
$(document).on('click', '.img-upload', function() {
  var title = $(this).data('title'),
      course_id = $(this).data('course-id'),
      ajaxFormUrl = $(this).data('url');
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
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
})
</script>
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
<script src='{{asset(theme."assets/page/".$custom_js."?v=".RELEASE_VERSION)}}'></script>
@endsection