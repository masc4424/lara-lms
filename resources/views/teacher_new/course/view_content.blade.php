@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.index')}}">{{__('adminstaticword.Course')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.content',$row->id)}}">{{$row->title}}</a>
</li>
@endsection
@section('title', $title)
@section('body')
<div class="row invoice-preview mt-3">
  <div class="col-9 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2 gap-1">
          <div class="me-1">
          <h4 class="mb-1"><a href="{{route('teacher.course.content',$row->id)}}"><i class="ti ti-arrow-left ti-sm me-2"></i></a> {{$course_structure_content_session->media_title}}</h4>
            <!-- <p class="mb-1">Prof. <span class="fw-medium"> Devonne Wallbridge </span></p> -->
          </div>
          <div>
            {!!$content_navigation!!}
          </div>
        </div>
        @if($course_structure_content_session->media_content)
          @if($course_structure_content_session->code=='video')
            @php $embeddedURL = \App\Helpers\CourseStructureHelper::getYoutubeEmbedUrl($course_structure_content_session->media_content); @endphp
            <iframe width="100%" height="380px" src="{{$embeddedURL}}"></iframe>
          @elseif($course_structure_content_session->code=='quiz' || $course_structure_content_session->code=='assignment')
            <div class="d-flex mt-5">
            @php $exam_status = getexaminationState($course_structure_content_session->media_content,Auth::User()->id); @endphp
            @if($exam_status && $exam_status->exam_scheduled_status=='resume_exam')
            <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{route('myexams.resume_exam',['slug' => str_slug($course_structure_content_session->media_title), 'id' => $course_structure_content_session->media_content])}}">{{csrf_field()}}<button type="submit" name="processed_examination" class="btn btn-label-primary btn-sm me-1 d-inline-flex px-4 waves-effect"><i class="ti ti-arrow-right ti-sm me-1"></i> Resume {{ucfirst($course_structure_content_session->code)}}</button></form>
            @else
            <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{route('myexams.preprocessing',['slug' => str_slug($course_structure_content_session->media_title), 'id' => $course_structure_content_session->media_content])}}">{{csrf_field()}}<button type="submit" name="processed_examination" class="btn btn-label-primary btn-sm me-1 d-inline-flex px-4 waves-effect"><i class="ti ti-arrow-right ti-sm me-1"></i> Start {{ucfirst($course_structure_content_session->code)}}</button></form>
            @endif
            @if($exam_status && $exam_status->exam_scheduled_status=='completed' && $exam_status->exam_type=='a')
            <a href="{{route('teacher.examination.student_summary',$course_structure_content_session->media_content)}}" class="btn btn-label-success btn-sm me-1 d-inline-flex px-4 waves-effect"><i class="ti ti-eye ti-sm me-1"></i> Check Paper</a>
            @endif
            </div>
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

              <object data="{{ AWS_PATH_SHOW }}/{{ $course_structure_content_session->media_path }}" type="application/pdf" width="100%" height="800px">
                <img src="{{ asset('images/errors/obj404error.png') }}" alt="Login Limit Reached Illustration" class="d-block m-auto"><br>
                <p class="text-center fs-4">File not found</p>
              </object>

              <!-- <a class="badge  bg-label-success pl-3 mb-2" href="#" onclick="window.open('{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}', '_blank', 'fullscreen=yes'); return false;">View <i class="menu-icon tf-icons ti ti-search" aria-hidden="true"></i></a>


              <iframe id="courseContent" src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}#toolbar=0&navpanes=0&scrollbar=0" frameBorder="0" scrolling="auto" width="100%" height="800px"></iframe> -->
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