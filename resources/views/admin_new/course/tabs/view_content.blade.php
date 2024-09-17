<div class="row invoice-preview mt-3">
  <div class="col-8 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2 gap-1">
          <div class="me-1">
            <h5 class="mb-1">{{$course_structure_content_session->media_title}}</h5>
            <!-- <p class="mb-1">Prof. <span class="fw-medium"> Devonne Wallbridge </span></p> -->
          </div>
          <div class="d-flex align-items-center  pt-2 pb-2">
            <span class="badge bg-label-danger">{{ucfirst($course_structure_content_session->code)}}</span>
            <!-- <i class="ti ti-share ti-sm mx-4"></i>
            <i class="ti ti-bookmarks ti-sm"></i> -->
          </div>
        </div>
        @if($course_structure_content_session->media_content)
          @if($course_structure_content_session->code=='video')
          @php $embeddedURL = \App\Helpers\CourseStructureHelper::getYoutubeEmbedUrl($course_structure_content_session->media_content); @endphp
          <iframe width="100%" height="380px" src="{{$embeddedURL}}"></iframe>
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
  <div class="col-4">
    <div class="card mb-4">
      <h5 class="card-header">Course Content</h5>
      <div class="card-body">
        <div id="jstree-basic">
          {!!$structure_hierarchy!!}
        </div>
      </div>
    </div>
  </div>
</div>