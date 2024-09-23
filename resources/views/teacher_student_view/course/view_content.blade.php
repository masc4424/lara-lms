@extends(teacher_student_view.'/layouts.master')
@section('parent_url', $parent_page_url)
@section('parent_title', __('adminstaticword.Student'). ' ' .__('adminstaticword.Course'). ' ' .__('adminstaticword.View'))
@section('title', $title)
@section('body')
<div class="row invoice-preview mt-3">
  <div class="col-9 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2 gap-1">
          <div class="me-1">
            <h4 class="mb-1"><a href="{{$parent_page_url}}"><i class="ti ti-arrow-left ti-sm me-2"></i></a> {{$course_structure_content_session->media_title}}</h4>
          </div>
          <div>
            {!!$content_navigation!!}
          </div>
        </div>
        @if($course_structure_content_session->media_content)
          @if($course_structure_content_session->code=='video')
          @php $embeddedURL = \App\Helpers\CourseStructureHelper::getYoutubeEmbedUrl($course_structure_content_session->media_content); @endphp
          <iframe width="100%" height="380px" src="{{$embeddedURL}}"></iframe>
          @elseif($course_structure_content_session->code=='link')
          <div class="mt-5 text-center">
            <h5>Click on the button below. The link will open in a new tab.</h5>
            <a class="btn btn-primary" href="{!!$course_structure_content_session->media_content!!}" target="_blank">Open URL <i class="ti ti-arrow-up-right"></i></a>
          </div>
          @else
          <div class="w-100">{!!$course_structure_content_session->media_content!!}</div>
          @endif
          @elseif(isset($course_structure_content_session->media_path) && $course_structure_content_session->media_path)
            @php
              $media_path = basename($course_structure_content_session->media_path); // To get file name
              $ext = pathinfo($media_path, PATHINFO_EXTENSION); // To get extension
              $file_name = pathinfo($media_path, PATHINFO_FILENAME).'.'.$ext;
            @endphp
            @if(in_array($ext,['jpg','png','jpeg','jfif']))
              <img src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}" style="width:100%; height:auto;">
            @elseif(in_array($ext,['pdf','txt']))

              <a class="badge  bg-label-success pl-3 mb-2" href="#" onclick="window.open('{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>


              <iframe id="courseContent" src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}#toolbar=0&navpanes=0&scrollbar=0" frameBorder="0" scrolling="auto" width="100%" height="800px"></iframe>
            @elseif(in_array($ext,['mp3']))
            <audio class="w-100" id="plyr-audio-player" controls>
              <source src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}" type="audio/mp3">
              Your browser does not support the video tag.
            </audio>
            @elseif(in_array($ext,['mp4']))
            <video
              class="w-100"
              id="plyr-video-player"
              playsinline
              controls>
              <source
                src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}"
                type="video/mp4" />
                Your browser does not support the video tag.
            </video>
            @endif
          @endif
      </div>
    </div>
  </div>
  <div class="col-3">
    <div class="accordion stick-top accordion-bordered course-content-fixed" id="collapse0">
      {!!$structure_hierarchy!!}      
    </div>
  </div>
</div>
@endsection