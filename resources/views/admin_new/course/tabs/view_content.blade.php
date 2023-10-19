<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3">
      <nav aria-label="breadcrumb" class="dashboard-hide">
        <ol class="breadcrumb">
          @foreach($breadcrumbs as $breadcrumb)
          <li class="breadcrumb-item">
            <a href="javascript:void(0);">{{$breadcrumb}}</a>
          </li>
          @endforeach
          <li class="breadcrumb-item active">{{$course_structure_content_session->media_title}}</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

<div class="row invoice-preview">
  <!-- Invoice -->
  <div class="col-12 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        @if($course_structure_content_session->media_content)
          {!!$course_structure_content_session->media_content!!}
          @elseif(isset($course_structure_content_session->media_path) && $course_structure_content_session->media_path)
            @php
              $media_path = basename($course_structure_content_session->media_path); // To get file name
              $ext = pathinfo($media_path, PATHINFO_EXTENSION); // To get extension
              $file_name = pathinfo($media_path, PATHINFO_FILENAME).'.'.$ext;
            @endphp
            @if(in_array($ext,['jpg','png','jpeg','jfif']))
              <img src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}" style="width:100%; height:auto;">
            @elseif(in_array($ext,['pdf','txt']))
              <iframe id="courseContent" src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}#toolbar=0&navpanes=0&scrollbar=0" frameBorder="0" scrolling="auto" width="100%" height="800px"></iframe>
            @elseif(in_array($ext,['mp3']))
            <audio class="w-100" id="plyr-audio-player" controls>
              <source src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}" type="audio/mp3">
              Your browser does not support the video tag.
            </audio>
            @elseif(in_array($ext,['mp4']))
            <video class="w-50" controls>
              <source src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            @endif
          @endif
      </div>
    </div>
  </div>
  <!-- /Invoice -->
</div>